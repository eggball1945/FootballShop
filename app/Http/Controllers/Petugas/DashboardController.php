<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $countPending = Order::where('status', 'pending')->count();
        $countProcessing = Order::where('status', 'processing')->count();
        $countCompleted = Order::whereIn('status', ['shipping', 'delivered'])->count();
        $recentOrders = Order::with('items')->orderBy('created_at', 'desc')->take(5)->get();

        return view('petugas.dashboard', compact(
            'countPending',
            'countProcessing',
            'countCompleted',
            'recentOrders'
        ));
    }
}
