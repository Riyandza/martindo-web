<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Customer;
use App\Models\DetailSale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Exports\TransactionsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $entries = $request->entries ?? 10;

        $transactions = Sale::with(['customer', 'staff'])
            ->when($search, function($query) use ($search) {
                return $query->where('id', 'like', "%{$search}%")
                    ->orWhereHas('customer', function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate($entries)
            ->withQueryString();

        return view('staff.transactions.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::where('stock', '>', 0)
            ->select('id', 'name', 'price', 'stock', 'image')
            ->orderBy('name')
            ->paginate(12);

        return view('staff.transactions.create', compact('products'));
    }

    public function addToCart(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $cart = session()->get('cart', []);

        if (isset($cart[$request->product_id])) {
            if ($cart[$request->product_id]['quantity'] + 1 > $product->stock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock'
                ]);
            }
            $cart[$request->product_id]['quantity']++;
        } else {
            $cart[$request->product_id] = [
                'name' => $product->name,
                'price' => $product->price,
                'amount' => 1,
                'stock' => $product->stock,
                'image' => $product->image
            ];
        }

        session()->put('cart', $cart);
        return response()->json([
            'success' => true,
            'cart' => $cart
        ]);
    }

    public function store(Request $request)
    {
        try {
            // Validasi request
            $validated = $request->validate([
                'products' => 'required|array|min:1',
                'products.*.id' => 'required|integer|exists:products,id',
                'products.*.price' => 'required|numeric|min:0',
                'products.*.quantity' => 'required|integer|min:1',
                'payment_amount' => 'required|numeric|min:0',
                'member_type' => 'required|in:non-member,member,new-member',
                'customer_phone' => 'required_if:member_type,member,new-member',
                'customer_name' => 'required_if:member_type,new-member',
                'use_points' => 'nullable|boolean'
            ]);

            DB::beginTransaction();

            // Calculate total
            $subtotal = collect($request->products)->sum(function ($item) {
                return $item['price'] * $item['quantity'];
            });

            // Handle customer/member and points
            $customer_id = null;
            $points_used = 0;
            $total_price = $subtotal;

            if ($request->member_type !== 'non-member') {
                $customer = $request->member_type === 'member'
                    ? Customer::where('no_telp', $request->customer_phone)->firstOrFail()
                    : Customer::create([
                        'name' => $request->customer_name,
                        'no_telp' => $request->customer_phone,
                        'poin' => 0
                    ]);

                $customer_id = $customer->id;

                // Handle points usage (1 point = Rp 1)
                if ($request->use_points && $customer->poin > 0) {
                    $points_used = min($subtotal, $customer->poin);
                    $total_price = $subtotal - $points_used;
                }
            }

            // Validasi jumlah pembayaran
            if ($request->payment_amount < $total_price) {
                throw new \Exception('Payment amount must be greater than or equal to total');
            }

            // Buat transaksi
            $sale = Sale::create([
                'sale_date' => now(),
                'total_price' => $total_price,
                'total_pay' => $request->payment_amount,
                'total_return' => $request->payment_amount - $total_price,
                'customer_id' => $customer_id,
                'staff_id' => auth()->id(),
                'poin' => floor($total_price / 100), // 1 point for every Rp 100
                'point_used' => $points_used
            ]);

            // Buat detail transaksi
            foreach ($request->products as $item) {
                $product = Product::findOrFail($item['id']);

                // Cek stok
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Insufficient stock for {$product->name}");
                }

                // Buat detail
                DetailSale::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['id'],
                    'amount' => $item['quantity'],
                    'sub_total' => $item['price'] * $item['quantity']
                ]);

                // Update stok
                $product->decrement('stock', $item['quantity']);
            }

            // Update customer points
            if (isset($customer) && $customer) {
                if ($points_used > 0) {
                    $customer->decrement('poin', $points_used);
                }
                $customer->increment('poin', floor($total_price / 100));
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaction completed successfully',
                'redirect' => route('staff.transactions.show', $sale->id)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function show(Sale $transaction)
    {
        $data = [
            'transaction' => $transaction,
            'transaction_date' => $transaction->created_at->setTimezone('Asia/Jakarta')->format('d M Y H:i:s'), // Format with correct timezone
            'cashier_name' => $transaction->staff->name,
            'customer_type' => $transaction->customer ? 'Member' : 'Non-Member',
            'customer_info' => $transaction->customer ? [
                'name' => $transaction->customer->name,
                'phone' => $transaction->customer->no_telp,
                'points' => $transaction->customer->poin
            ] : null,
            'details' => $transaction->details->map(function($detail) {
                return [
                    'product_name' => optional($detail->product)->name ?? 'Product Deleted',
                    'price' => optional($detail->product)->price ?? 0,
                    'amount' => $detail->amount,
                    'sub_total' => $detail->sub_total
                ];
            })->toArray(),
            'subtotal' => $transaction->total_price + ($transaction->point_used ?? 0),
            'point_used' => $transaction->point_used,
            'total' => $transaction->total_price ?? 0,  
            'paid_amount' => $transaction->total_pay ?? 0,
            'change' => $transaction->total_return ?? 0
        ];

        return view('staff.transactions.show', compact('data'));
    }

    public function checkCustomer(Request $request)
    {
        $customer = Customer::where('no_telp', $request->phone)
            ->select('id', 'name', 'no_telp', 'poin', 'created_at')
            ->first();

        return response()->json([
            'customer' => $customer,
            'isNewMember' => $customer ? false : true
        ]);
    }

    public function storeMember(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|unique:customers,no_telp'
        ]);

        $customer = Customer::create([
            'name' => $validated['name'],
            'no_telp' => $validated['phone'],
            'poin' => 0
        ]);

        return response()->json([
            'customer' => $customer,
            'isNewMember' => true
        ]);
    }

    public function search(Request $request)
    {
        $query = Product::where('stock', '>', 0);

        if ($request->q) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        $products = $query->select('id', 'name', 'price', 'stock', 'image')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'products' => $products->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'stock' => $product->stock,
                    'image' => $product->image ? asset('storage/' . $product->image) : null,
                    'formatted_price' => 'Rp ' . number_format($product->price, 0, ',', '.')
                ];
            })
        ]);
    }

    public function checkMember(Request $request)
    {
        try {
            $phone = $request->query('phone');
            
            if (!$phone) {
                return response()->json([
                    'success' => false,
                    'message' => 'Phone number is required'
                ], 400);
            }

            $customer = Customer::where('no_telp', $phone)
                ->select('id', 'name', 'no_telp', 'poin')
                ->first();

            return response()->json([
                'success' => true,
                'customer' => $customer,
                'isNewMember' => is_null($customer)
            ]);
        } catch (\Exception $e) {
            \Log::error('Member check error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error checking member status'
            ], 500);
        }
    }

    public function export() 
    {
        try {
            return Excel::download(
                new TransactionsExport, 
                'transactions-' . now()->format('Y-m-d') . '.xlsx'
            );
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to export transactions: ' . $e->getMessage());
        }
    }

    public function printReceipt(Sale $transaction)
    {
        $data = [
            'transaction' => $transaction,
            'transaction_date' => $transaction->created_at->setTimezone('Asia/Jakarta')->format('d M Y H:i:s'),
            'cashier_name' => $transaction->staff->name,
            'customer_info' => $transaction->customer ? [
                'name' => $transaction->customer->name,
                'phone' => $transaction->customer->no_telp,
                'points' => $transaction->customer->poin
            ] : null,
            'details' => $transaction->details->map(function($detail) {
                return [
                    'product_name' => optional($detail->product)->name ?? 'Product Deleted',
                    'price' => optional($detail->product)->price ?? 0,
                    'amount' => $detail->amount,
                    'sub_total' => $detail->sub_total
                ];
            })->toArray(),
            'total' => $transaction->total_price,
            'paid_amount' => $transaction->total_pay,
            'change' => $transaction->total_return
        ];

        $pdf = PDF::loadView('staff.transactions.pdf.receipt', compact('data'));
        $pdf->setPaper('a5', 'portrait');
        
        return $pdf->stream("receipt-{$transaction->id}.pdf");
    }
}
