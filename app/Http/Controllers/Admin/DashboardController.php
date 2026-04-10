<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total_amount');
        $totalOrders = Order::count();
        $totalUsers = User::count();
        $stockWarnings = Product::where('stock', '<', 10)->count();

        // Monthly Sales Data for Chart
        $salesData = Order::where('status', '!=', 'cancelled')
            ->whereYear('order_date', date('Y'))
            ->select(
                DB::raw('DATE_FORMAT(order_date, "%m") as month'),
                DB::raw('SUM(total_amount) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();

        // Fill missing months with 0
        $monthlySales = [];
        for ($i = 1; $i <= 12; $i++) {
            $month = str_pad($i, 2, '0', STR_PAD_LEFT);
            $monthlySales[] = $salesData[$month] ?? 0;
        }

        // Daily Sales Data for Current Month
        $daysInMonth = now()->daysInMonth;
        $dailySalesData = Order::where('status', '!=', 'cancelled')
            ->whereMonth('order_date', date('m'))
            ->whereYear('order_date', date('Y'))
            ->select(
                DB::raw('DATE_FORMAT(order_date, "%d") as day'),
                DB::raw('SUM(total_amount) as total')
            )
            ->groupBy('day')
            ->get()
            ->pluck('total', 'day')
            ->toArray();

        $dailySales = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $day = str_pad($i, 2, '0', STR_PAD_LEFT);
            $dailySales[] = $dailySalesData[$day] ?? 0;
        }

        $yearlyTotal = array_sum($monthlySales);
        $monthlyTotal = array_sum($dailySales);

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'totalUsers',
            'stockWarnings',
            'monthlySales',
            'dailySales',
            'daysInMonth',
            'yearlyTotal',
            'monthlyTotal'
        ));
    }
}