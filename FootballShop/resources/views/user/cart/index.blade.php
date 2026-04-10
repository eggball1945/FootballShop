@extends('user.layouts.user')

@section('title', 'Keranjang Belanja - FootballShop')

@section('content')
<div class="bg-white min-h-screen py-20 px-6 md:px-12">
    <div class="max-w-7xl mx-auto">
        <!-- BREADCRUMBS & TITLE -->
        <div class="mb-16 space-y-6">
            <nav class="flex items-center gap-4 text-[10px] font-black uppercase tracking-[0.3em] italic text-slate-400">
                <a href="/" class="hover:text-primary transition-colors">BERANDA</a>
                <span class="w-1 h-1 bg-slate-200 rounded-full"></span>
                <span class="text-primary">KERANJANG ELITE</span>
            </nav>
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-8">
                <h1 class="text-5xl md:text-7xl font-black italic uppercase tracking-tighter text-dark leading-none">TAS <span class="text-primary">BELANJA</span> ANDA</h1>
                <p class="text-slate-400 font-bold italic tracking-tight uppercase text-xs">Total Item: <span class="text-dark">{{ count($cartItems) }}</span></p>
            </div>
        </div>

        @if(count($cartItems) > 0)
        <div class="flex flex-col lg:flex-row gap-20">
            <!-- CART ITEMS LIST -->
            <div class="flex-1 space-y-8">
                @foreach($cartItems as $item)
                <div class="group flex flex-col sm:flex-row gap-8 pb-12 border-b border-slate-100 last:border-0 hover:translate-x-2 transition-transform duration-500">
                    <!-- Product Image -->
                    <div class="relative w-full sm:w-48 aspect-square rounded-[2rem] overflow-hidden bg-slate-50 border border-black/5 premium-shadow">
                        <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-all duration-700">
                    </div>

                    <!-- Product Info -->
                    <div class="flex-1 flex flex-col justify-between py-2 space-y-6">
                        <div class="space-y-2">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="text-[8px] font-black uppercase tracking-[0.3em] text-primary italic mb-1">{{ $item['brand'] }} • {{ $item['category'] }}</p>
                                    <h3 class="text-2xl font-black italic text-dark uppercase tracking-tighter leading-tight">{{ $item['name'] }}</h3>
                                </div>
                                <form action="{{ route('cart.remove', $item['id']) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-slate-300 hover:text-red-500 transition-colors p-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Ukuran: <span class="text-dark">{{ $item['size'] }}</span></p>
                        </div>

                        <div class="flex items-end justify-between pt-4">
                            <!-- Quantity Controls -->
                            <div class="flex items-center bg-slate-50 rounded-2xl p-1 border border-slate-100">
                                <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="inline flex">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $item['id'] }}">
                                    <input type="hidden" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}">
                                    <button type="submit" class="w-10 h-10 flex items-center justify-center text-dark hover:text-primary transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                    </button>
                                </form>
                                <span class="w-10 text-center font-black italic text-sm text-dark">{{ $item['quantity'] }}</span>
                                <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="inline flex">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $item['id'] }}">
                                    <input type="hidden" name="quantity" value="{{ $item['quantity'] + 1 }}">
                                    <button type="submit" class="w-10 h-10 flex items-center justify-center text-dark hover:text-primary transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </button>
                                </form>
                            </div>
                            <p class="text-2xl font-black italic text-dark tracking-tighter">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- ORDER SUMMARY -->
            <aside class="lg:w-[400px]">
                <div class="bg-slate-50 rounded-[3rem] p-10 md:p-12 space-y-10 sticky top-32 border border-slate-100 premium-shadow">
                    <h2 class="text-3xl font-black italic uppercase tracking-tighter text-dark border-l-8 border-primary pl-6 leading-none">RINGKASAN <br> PESANAN</h2>
                    
                    <div class="space-y-6 pt-4">
                        <div class="flex justify-between items-center text-xs font-black uppercase tracking-widest italic text-slate-400">
                            <span>Subtotal</span>
                            <span class="text-dark">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-xs font-black uppercase tracking-widest italic text-slate-400">
                            <span>PPN (11%)</span>
                            <span class="text-dark">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-xs font-black uppercase tracking-widest italic text-slate-400 pb-8 border-b border-slate-200">
                            <span>Pengiriman</span>
                            <span class="text-primary italic">GRATIS ELITE</span>
                        </div>
                        <div class="flex justify-between items-end pt-4">
                            <span class="text-[10px] font-black uppercase tracking-[0.4em] italic text-dark">TOTAL</span>
                            <span class="text-4xl font-black italic text-primary tracking-tighter">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="space-y-4 pt-10">
                        <a href="{{ route('checkout.index') }}" class="w-full bg-dark text-white py-6 rounded-3xl font-black text-xs uppercase tracking-widest hover:bg-primary hover:scale-105 transition-all shadow-xl shadow-dark/10 group flex items-center justify-center gap-4">
                            <span>LANJUT KE PEMBAYARAN</span>
                            <svg class="w-4 h-4 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="{{ route('shop.index') }}" class="w-full block bg-white border border-slate-200 text-slate-400 py-6 rounded-3xl font-black text-xs uppercase tracking-widest hover:border-dark hover:text-dark text-center transition-all italic">Lanjut Belanja</a>
                    </div>

                    <!-- Trust Badges -->
                    <div class="pt-10 flex justify-center gap-6 opacity-30 grayscale pointer-events-none">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" class="h-4" alt="Visa">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-6" alt="Mastercard">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/4/41/PayPal_logo.svg" class="h-4" alt="Paypal">
                    </div>
                </div>
            </aside>
        </div>
        @else
        <!-- EMPTY STATE -->
        <div class="flex flex-col items-center justify-center py-40 space-y-12 bg-slate-50/50 rounded-[4rem] border border-dashed border-slate-200">
            <div class="relative">
                <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center premium-shadow">
                    <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 11-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <span class="absolute -top-2 -right-2 bg-primary w-8 h-8 rounded-full border-4 border-white"></span>
            </div>
            <div class="text-center space-y-4">
                <h3 class="text-3xl font-black italic text-dark uppercase tracking-tighter">KERANJANG ANDA KOSONG</h3>
                <p class="text-slate-400 font-bold italic tracking-tight text-lg">Mulailah petualangan elite Anda dan temukan perlengkapan terbaik.</p>
            </div>
            <a href="{{ route('shop.index') }}" class="bg-primary text-white px-12 py-5 rounded-full font-black text-xs uppercase tracking-widest italic hover:bg-dark transition-all shadow-xl shadow-primary/20">Jelajahi Toko Pro</a>
        </div>
        @endif
    </div>
</div>

<style>
    .premium-shadow {
        box-shadow: 0 30px 60px -20px rgba(0, 0, 0, 0.05);
    }
    .premium-shadow:hover {
        box-shadow: 0 40px 80px -20px rgba(0, 119, 255, 0.1);
    }
</style>
@endsection
