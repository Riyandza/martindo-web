<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Models\User;
use App\Models\DetailSale;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics cards data
        $currentMonthSales = Sale::whereMonth('created_at', Carbon::now()->month)
            ->sum('total_price');
        $totalProducts = Product::count();
        $totalCustomers = Customer::count();
        $totalStaff = User::where('role', 'staff')->count();

        // Weekly sales chart data (last 6 weeks)
        $weeklySales = Sale::select(
            DB::raw('DATE_FORMAT(created_at, "%v") as week'),
            DB::raw('DATE_FORMAT(created_at, "%d/%m") as week_date'),
            DB::raw('SUM(total_price) as total')
        )
            ->whereDate('created_at', '>=', Carbon::now()->subWeeks(6))
            ->groupBy('week', 'week_date')
            ->orderBy('created_at')
            ->get();

        // Top selling products chart data
        $topProducts = DetailSale::select(
            'products.name as product_name',
            DB::raw('SUM(detail_sales.amount) as total_sold')
        )
            ->join('products', 'products.id', '=', 'detail_sales.product_id')
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        if ($topProducts->isEmpty()) {
            $topProducts = collect([
                ['product_name' => 'No sales yet', 'total_sold' => 1]
            ]);
        }

        // Recent transactions
        $recentTransactions = Sale::with(['customer', 'staff'])
            ->latest()
            ->take(5)
            ->get();

        // Low stock products
        $lowStockProducts = Product::where('stock', '<=', 10)
            ->get();

        return view('admin.dashboard', compact(
            'currentMonthSales',
            'totalProducts',
            'totalCustomers',
            'totalStaff',
            'weeklySales',
            'topProducts',
            'recentTransactions',
            'lowStockProducts'
        ));
    }
}

