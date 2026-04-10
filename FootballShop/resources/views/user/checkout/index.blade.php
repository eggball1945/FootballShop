@extends('user.layouts.user')

@section('title', 'Pembayaran Elite - FootballShop')

@section('content')
<div class="bg-white min-h-screen py-20 px-6 md:px-12">
    <div class="max-w-7xl mx-auto">
        <!-- HEADER & PROGRESS -->
        <div class="mb-20 space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-8">
                <div class="space-y-4">
                    <nav class="flex items-center gap-4 text-[10px] font-black uppercase tracking-[0.3em] italic text-slate-400">
                        <a href="/" class="hover:text-primary transition-colors">BERANDA</a>
                        <span class="w-1 h-1 bg-slate-200 rounded-full"></span>
                        <a href="{{ route('cart.index') }}" class="hover:text-primary transition-colors">KERANJANG</a>
                        <span class="w-1 h-1 bg-slate-200 rounded-full"></span>
                        <span class="text-primary">CHECKOUT</span>
                    </nav>
                    <h1 class="text-5xl md:text-7xl font-black italic uppercase tracking-tighter text-dark leading-none">SELESAIKAN <span class="text-primary">PESANAN</span></h1>
                </div>
                
                <!-- Progress Steps -->
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center font-black italic text-xs">1</span>
                        <span class="text-[10px] font-black uppercase tracking-widest italic text-dark">Informasi</span>
                    </div>
                    <div class="h-px w-8 bg-slate-200"></div>
                    <div class="flex items-center gap-3 opacity-30">
                        <span class="w-8 h-8 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center font-black italic text-xs">2</span>
                        <span class="text-[10px] font-black uppercase tracking-widest italic text-slate-400">Review</span>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('checkout.process') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-20">
            @csrf
            <!-- LEFT: FORMS -->
            <div class="lg:col-span-7 space-y-16">
                <!-- Shipping Info (Auto from Profile) -->
                <section class="space-y-10">
                    <div class="flex items-center gap-6">
                        <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark shrink-0">Alamat Pengiriman</h2>
                        <div class="h-[2px] bg-slate-100 w-full rounded-full"></div>
                    </div>
                    
                    @php
                        $user = auth()->user();
                        $profileComplete = $user->name && $user->phone && $user->address;
                    @endphp

                    @if(!$profileComplete)
                        <div class="bg-amber-50 border border-amber-200 rounded-3xl p-6 flex items-start gap-4">
                            <svg class="w-6 h-6 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
                            <div>
                                <p class="text-sm font-black italic text-amber-800">Profil belum lengkap!</p>
                                <p class="text-xs text-amber-600 font-bold italic mt-1">Lengkapi nama, telepon & alamat di halaman profil agar data pengiriman terisi otomatis.</p>
                                <a href="{{ route('user.profile') }}" class="inline-block mt-3 bg-amber-500 text-white px-5 py-2 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-amber-600 transition-all">
                                    Lengkapi Profil
                                </a>
                            </div>
                        </div>
                    @endif

                    <input type="hidden" name="shipping_name" value="{{ $user->name }}">
                    <input type="hidden" name="shipping_phone" value="{{ $user->phone }}">
                    <input type="hidden" name="shipping_address" value="{{ $user->address }}">

                    <div class="bg-slate-50 rounded-3xl border border-slate-100 p-8 space-y-6">
                        <div class="flex items-center justify-between">
                            <p class="text-[10px] font-black uppercase tracking-widest italic text-slate-400">Data dari profil anda</p>
                            <a href="{{ route('user.profile') }}" class="text-[10px] font-black uppercase tracking-widest italic text-primary hover:text-dark transition-colors flex items-center gap-2">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                Ubah di Profil
                            </a>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <p class="text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Nama Penerima</p>
                                <p class="text-sm font-bold text-dark bg-white rounded-xl px-5 py-3 border border-slate-100">{{ $user->name ?: '—' }}</p>
                            </div>
                            <div class="space-y-2">
                                <p class="text-[9px] font-black uppercase tracking-widest text-slate-400 italic">No. Telepon</p>
                                <p class="text-sm font-bold text-dark bg-white rounded-xl px-5 py-3 border border-slate-100">{{ $user->phone ?: '—' }}</p>
                            </div>
                            <div class="md:col-span-2 space-y-2">
                                <p class="text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Alamat Pengiriman</p>
                                <p class="text-sm font-bold text-dark bg-white rounded-xl px-5 py-3 border border-slate-100 leading-relaxed">{{ $user->address ?: '—' }}</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Payment Method Form -->
                <section class="space-y-10">
                    <div class="flex items-center gap-6">
                        <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark shrink-0">Metode Pembayaran</h2>
                        <div class="h-[2px] bg-slate-100 w-full rounded-full"></div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6" x-data="{ selected: 'bank' }">
                        <input type="hidden" name="payment_method" :value="selected">
                        <!-- Bank Transfer -->
                        <div @click="selected = 'bank'" :class="selected === 'bank' ? 'border-primary ring-4 ring-primary/10 bg-white' : 'border-slate-100 bg-slate-50'" class="group cursor-pointer rounded-3xl border-2 p-8 transition-all duration-300">
                            <div class="h-12 flex items-center mb-6">
                                <svg :class="selected === 'bank' ? 'text-primary' : 'text-slate-300'" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
                            </div>
                            <p :class="selected === 'bank' ? 'text-dark' : 'text-slate-400'" class="text-xs font-black uppercase tracking-widest italic leading-tight">Transfer <br> Bank Elite</p>
                        </div>

                        <!-- Cash on Delivery (COD) -->
                        <div @click="selected = 'cod'" :class="selected === 'cod' ? 'border-primary ring-4 ring-primary/10 bg-white' : 'border-slate-100 bg-slate-50'" class="group cursor-pointer rounded-3xl border-2 p-8 transition-all duration-300">
                            <div class="h-12 flex items-center mb-6">
                                <svg :class="selected === 'cod' ? 'text-primary' : 'text-slate-300'" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <p :class="selected === 'cod' ? 'text-dark' : 'text-slate-400'" class="text-xs font-black uppercase tracking-widest italic leading-tight">Cash on <br> Delivery (COD)</p>
                        </div>
                    </div>
                </section>
            </div>

            <!-- RIGHT: SUMMARY -->
            <aside class="lg:col-span-5">
                <div class="bg-slate-50 rounded-[4rem] p-12 md:p-16 space-y-12 sticky top-32 border border-slate-100 premium-shadow">
                    <h2 class="text-3xl font-black italic uppercase tracking-tighter text-dark leading-none">RINGKASAN <br> AKHIR</h2>

                    <!-- Items Mini List -->
                    <div class="space-y-6 max-h-[300px] overflow-y-auto pr-4 scrollbar-thin">
                        @foreach($cartItems as $item)
                        <div class="flex items-center gap-6 group">
                            <div class="w-20 h-20 rounded-2xl overflow-hidden bg-white border border-slate-100 shrink-0">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-all duration-500">
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-black italic text-sm text-dark truncate">{{ $item['name'] }}</h4>
                                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Qty: {{ $item['quantity'] }} • {{ $item['brand'] }}</p>
                            </div>
                            <p class="font-black italic text-sm text-dark">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                        </div>
                        @endforeach
                    </div>

                    <!-- Totals -->
                    <div class="space-y-4 pt-8 border-t border-slate-200">
                        <div class="flex justify-between items-center text-xs font-black uppercase tracking-widest italic text-slate-400">
                            <span>Subtotal</span>
                            <span class="text-dark">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-xs font-black uppercase tracking-widest italic text-slate-400">
                            <span>PPN (11%)</span>
                            <span class="text-dark">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-end pt-4">
                            <span class="text-[10px] font-black uppercase tracking-[0.4em] italic text-dark">TOTAL LUNAS</span>
                            <span class="text-4xl font-black italic text-primary tracking-tighter">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Action -->
                    <div class="space-y-6 pt-6">
                        <button type="submit" class="w-full bg-primary text-white py-6 rounded-3xl font-black text-xs uppercase tracking-widest hover:bg-dark hover:scale-105 transition-all shadow-2xl shadow-primary/20 flex items-center justify-center gap-4">
                            <span>BAYAR SEKARANG</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </button>
                        <p class="text-[9px] text-center font-black uppercase tracking-widest text-slate-400 italic">Transaksi Aman & Terenkripsi Sesuai Standar Elite</p>
                    </div>
                </div>
            </aside>
        </form>
    </div>
</div>

<style>
    .premium-shadow {
        box-shadow: 0 40px 80px -30px rgba(0, 0, 0, 0.08);
    }
    .scrollbar-thin::-webkit-scrollbar {
        width: 4px;
    }
    .scrollbar-thin::-webkit-scrollbar-track {
        background: #f8fafc;
    }
    .scrollbar-thin::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }
</style>
@endsection
