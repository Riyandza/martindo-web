<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Get today's sales
        $todaySales = Sale::where('staff_id', Auth::id())
            ->whereDate('created_at', Carbon::today())
            ->sum('total_price');

        // Get last transaction time
        $lastTransaction = Sale::where('staff_id', Auth::id())
            ->latest()
            ->first();

        return view('staff.dashboard', compact('todaySales', 'lastTransaction'));
    }
}
