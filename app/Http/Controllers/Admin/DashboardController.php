<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // Dashboard admin
    public function index()
    {
        $now       = Carbon::now();
        $thisMonth = $now->month;
        $thisYear  = $now->year;
        $lastMonth = $now->copy()->subMonth();

        $totalRevenue = Order::whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
            ->sum('total_amount');

        $lastMonthRevenue = Order::whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
            ->whereMonth('created_at', $lastMonth->month)
            ->whereYear('created_at', $lastMonth->year)
            ->sum('total_amount');

        $revenueGrowth = $lastMonthRevenue > 0
            ? round((($totalRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1)
            : 0;

        $newOrdersCount    = Order::whereMonth('created_at', $thisMonth)->whereYear('created_at', $thisYear)->count();
        $pendingOrderCount = Order::where('status', 'pending')->count();

        $totalProducts    = Product::where('is_active', true)->count();
        $lowStockCount    = Product::where('is_active', true)->where('stock', '<', 10)->count();

        $totalBuyers = User::where('role', 'buyer')->count();

        $weeklySales = Order::selectRaw('WEEK(created_at, 1) as week_num, SUM(total_amount) as total')
            ->whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
            ->whereMonth('created_at', $thisMonth)
            ->whereYear('created_at', $thisYear)
            ->groupBy('week_num')
            ->orderBy('week_num')
            ->pluck('total', 'week_num')
            ->toArray();

        $weekKeys   = array_keys($weeklySales ?: []);
        $minWeek    = !empty($weekKeys) ? min($weekKeys) : 1;
        $chartData  = [];
        for ($i = 0; $i < 4; $i++) {
            $key          = $minWeek + $i;
            $chartData[]  = (int) ($weeklySales[$key] ?? 0);
        }
        $maxChart = max($chartData) ?: 1;

        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'revenueGrowth',
            'newOrdersCount',
            'pendingOrderCount',
            'totalProducts',
            'lowStockCount',
            'totalBuyers',
            'chartData',
            'maxChart',
            'recentOrders'
        ));
    }
}
