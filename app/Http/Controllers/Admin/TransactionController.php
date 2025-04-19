<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $dateFilter = $request->date;
        $staffFilter = $request->staff;

        $transactions = Sale::with(['customer', 'staff'])
            ->when($search, function($query) use ($search) {
                return $query->whereHas('customer', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })->orWhereHas('staff', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->when($dateFilter, function($query) use ($dateFilter) {
                return $query->whereDate('created_at', $dateFilter);
            })
            ->when($staffFilter, function($query) use ($staffFilter) {
                return $query->where('staff_id', $staffFilter);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $staffMembers = \App\Models\User::where('role', 'staff')->get();

        return view('admin.transactions.index', compact('transactions', 'search', 'dateFilter', 'staffFilter', 'staffMembers'));
    }

    public function show(Sale $transaction)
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

        return view('admin.transactions.show', compact('data'));
    }

    public function destroy(Sale $transaction)
    {
        $transaction->delete();
        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaction deleted successfully');
    }

    public function printReceipt(Sale $transaction)
    {
        $data = [
            'transaction' => $transaction,
            'transaction_date' => $transaction->formatted_date,
            'cashier_name' => $transaction->staff->name,
            'customer_info' => $transaction->customer ? [
                'name' => $transaction->customer->name,
                'phone' => $transaction->customer->no_telp,
                'points' => $transaction->customer->poin
            ] : null,
            'details' => $transaction->detailSales->map(function($detail) {
                return [
                    'product_name' => $detail->product->name ?? 'Product Deleted',
                    'price' => $detail->product->price ?? 0,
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
