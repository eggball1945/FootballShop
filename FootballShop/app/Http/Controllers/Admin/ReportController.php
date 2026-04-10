<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        // Simple report: show completed/paid orders
        $completedOrders = Order::whereIn('status', ['completed', 'paid', 'shipped'])
            ->with(['user', 'items'])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalRevenue = $completedOrders->sum('total_amount');
        
        $totalItemsSold = 0;
        foreach ($completedOrders as $order) {
            $totalItemsSold += $order->items->sum('quantity');
        }

        return view('admin.reports.index', compact('completedOrders', 'totalRevenue', 'totalItemsSold'));
    }
}
