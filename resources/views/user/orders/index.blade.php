@extends('user.layouts.user')

@section('title', 'Pesanan Saya - FootballShop')

@section('content')
<div class="max-w-7xl mx-auto px-6 md:px-12 py-20">
    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-10 mb-20">
        <div class="space-y-3">
            <p class="text-primary text-xs font-black uppercase tracking-widest italic leading-none">Riwayat Transaksi</p>
            <h1 class="text-4xl md:text-6xl font-black tracking-tighter italic uppercase leading-none text-dark">Pesanan <br> Saya</h1>
            <p class="text-slate-400 text-sm italic font-bold tracking-tight">Pantau status pengiriman perlengkapan elite Anda secara real-time.</p>
        </div>
        <div class="flex gap-4">
            <div class="px-6 py-3 bg-slate-50 border border-slate-100 rounded-2xl text-[10px] font-black uppercase tracking-widest italic text-slate-400">
                Total Pesanan: {{ count($orders ?? []) }}
            </div>
        </div>
    </div>

    @if(count($orders ?? []) > 0)
        <div class="space-y-8">
            @foreach($orders as $order)
            <div class="bg-white rounded-[2.5rem] p-10 premium-shadow border border-black/5 flex flex-col md:flex-row justify-between items-center gap-10 group hover:-translate-y-1 transition-all">
                <div class="flex items-center gap-8">
                    <div class="w-20 h-20 bg-slate-50 rounded-3xl overflow-hidden flex items-center justify-center text-primary premium-shadow group-hover:scale-110 transition-transform">
                        @if($order->items->count() > 0)
                            <img src="{{ asset($order->items->first()->image) }}" alt="Order Item" class="w-full h-full object-cover">
                        @else
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        @endif
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-black text-slate-400 uppercase tracking-widest italic leading-none">{{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</p>
                        <h3 class="text-2xl font-black italic text-dark uppercase tracking-tighter leading-none">{{ $order->order_number }}</h3>
                        <p class="text-primary font-black text-lg italic tracking-tight">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-10">
                    <div class="text-right hidden md:block space-y-1">
                        <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest italic">Status Saat Ini</p>
                        @php
                            $statusLabel = [
                                'pending' => 'Menunggu',
                                'processing' => 'Diproses',
                                'shipping' => 'Dikirim',
                                'delivered' => 'Selesai',
                                'cancelled' => 'Dibatalkan'
                            ][$order->status] ?? 'Unknown';
                            
                            $statusColor = [
                                'pending' => 'bg-amber-500',
                                'processing' => 'bg-blue-500',
                                'shipping' => 'bg-primary',
                                'delivered' => 'bg-emerald-500',
                                'cancelled' => 'bg-red-500'
                            ][$order->status] ?? 'bg-slate-400';
                        @endphp
                        <span class="inline-block px-4 py-1.5 {{ $statusColor }} text-white text-[9px] font-black rounded-full uppercase tracking-widest italic">{{ $statusLabel }}</span>
                    </div>
                    <a href="{{ route('user.orders.show', $order->id) }}" class="bg-dark text-white px-8 py-4 rounded-full font-black text-[10px] uppercase tracking-widest italic hover:bg-primary transition-all">Lihat Detail</a>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <!-- EMPTY STATE -->
        <div class="bg-slate-50 rounded-[3rem] p-32 text-center space-y-8 premium-shadow border border-slate-100">
            <div class="w-32 h-32 bg-white rounded-[2.5rem] flex items-center justify-center text-slate-200 mx-auto premium-shadow">
                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
            <div class="space-y-3">
                <h2 class="text-3xl font-black italic uppercase tracking-tighter text-dark">Belum Ada Pesanan</h2>
                <p class="text-slate-400 text-sm italic font-bold max-w-xs mx-auto">Anda belum melakukan transaksi di FootballShop. Mulai belanja sekarang untuk meningkatkan performa Anda.</p>
            </div>
            <a href="/" class="inline-block bg-primary text-white px-12 py-5 rounded-full font-black text-xs uppercase tracking-widest hover:bg-dark transition-all italic shadow-2xl shadow-primary/20">Mulai Belanja</a>
        </div>
    @endif
</div>
@endsection
