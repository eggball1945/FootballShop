<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')->where('user_id', Auth::id())->orderBy('order_date', 'desc')->get();

        
        // If no orders, let's create some mock ones for demonstration if the table is empty
        if ($orders->isEmpty()) {
            // This is just for demonstration purposes
            /*
            Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'total_amount' => 1999000,
                'status' => 'shipping',
                'order_date' => now()->subDays(2),
            ]);
            Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'total_amount' => 4299000,
                'status' => 'delivered',
                'order_date' => now()->subDays(10),
            ]);
            $orders = Order::where('user_id', Auth::id())->orderBy('order_date', 'desc')->get();
            */
        }

        return view('user.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('items')->where('user_id', Auth::id())->findOrFail($id);
        return view('user.orders.show', compact('order'));
    }

    public function uploadPaymentProof(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        if ($request->hasFile('payment_proof')) {
            $image = $request->file('payment_proof');
            $filename = 'proof_' . $order->order_number . '_' . time() . '.' . $image->getClientOriginalExtension();
            
            // Move to public/uploads/payments
            $image->move(public_path('uploads/payments'), $filename);

            $order->update([
                'payment_proof' => 'uploads/payments/' . $filename,
                'payment_status' => 'pending_confirmation'
            ]);

            return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah. Mohon tunggu verifikasi petugas.');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah bukti pembayaran.');
    }
}
