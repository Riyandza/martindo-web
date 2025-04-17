<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;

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
        $transaction->load(['detailSales.product', 'customer', 'staff']);
        return view('admin.transactions.show', compact('transaction'));
    }

    public function destroy(Sale $transaction)
    {
        $transaction->delete();
        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaction deleted successfully');
    }
}
