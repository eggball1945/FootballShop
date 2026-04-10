<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = session()->get('cart', []);
        
        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        $subtotal = collect($cartItems)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        $tax = $subtotal * 0.11; // PPN 11%
        $total = $subtotal + $tax;

        return view('user.checkout.index', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total
        ]);
    }

    public function process(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        // Ensure user has profile info
        if (!$user->phone || !$user->address) {
            return redirect()->route('user.profile')->with('error', 'Silakan lengkapi nomor telepon dan alamat Anda di profil sebelum melakukan pemesanan.');
        }

        $request->validate([
            'payment_method' => 'required|string|in:bank,cod',
        ]);

        $cartItems = session()->get('cart', []);
        
        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        $subtotal = collect($cartItems)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });
        $tax = $subtotal * 0.11;
        $total = $subtotal + $tax;

        // Create Order
        $order = \App\Models\Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'total_amount' => $total,
            'status' => 'pending',
            'order_date' => now(),
            'shipping_name' => $user->name,
            'shipping_phone' => $user->phone,
            'shipping_address' => $user->address,
            'payment_method' => $request->payment_method,
        ]);

        // Create Order Items
        foreach ($cartItems as $item) {
            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'product_name' => $item['name'] ?? 'Unknown Product',
                'brand' => $item['brand'] ?? '',
                'category' => $item['category'] ?? '',
                'image' => $item['image'] ?? '',
                'price' => $item['price'] ?? 0,
                'quantity' => $item['quantity'] ?? 1,
            ]);
        }

        // Clear Cart
        session()->forget('cart');

        return redirect()->route('checkout.payment', $order->id)->with('success', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran.');
    }

    public function payment($id)
    {
        $order = \App\Models\Order::with('items')->findOrFail($id);
        
        // Security check
        if ($order->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403);
        }

        return view('user.checkout.payment', compact('order'));
    }

    public function confirmPayment(\App\Models\Order $order)
    {
        // Security check
        if ($order->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403);
        }

        $order->update(['payment_status' => 'pending_confirmation']);

        return redirect()->back()->with('success', 'Konfirmasi pembayaran berhasil dikirim. Admin akan segera memverifikasi pesanan Anda.');
    }
}
