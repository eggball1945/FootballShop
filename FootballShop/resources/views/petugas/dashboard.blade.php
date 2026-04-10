@extends('petugas.layouts.petugas')

@section('title', 'Dasbor Kerja - Petugas')
@section('header_title', 'Ringkasan Tugas Operasional')
@section('header_subtitle', 'Tinjau pesanan tertunda dan optimalkan layanan pelanggan.')

@section('content')
<div class="space-y-12">

    <!-- KPI Cards -->
    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8">
        <!-- New Orders -->
        <div class="bg-white rounded-[2.5rem] p-10 border border-black/5 premium-shadow hover:-translate-y-2 transition-all group">
            <div class="w-16 h-16 bg-blue-50 text-blue-500 rounded-3xl flex items-center justify-center font-black italic shadow-lg shadow-blue-500/10 mb-8 group-hover:scale-110 transition-transform">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <p class="text-xs font-black uppercase tracking-widest text-slate-400 italic mb-2">Pesanan Baru (Menunggu)</p>
            <h3 class="text-5xl font-black italic tracking-tighter text-dark leading-none">
                {{ $countPending }}
            </h3>
        </div>

        <!-- Processing Orders -->
        <div class="bg-white rounded-[2.5rem] p-10 border border-black/5 premium-shadow hover:-translate-y-2 transition-all group">
            <div class="w-16 h-16 bg-primary/10 text-primary rounded-3xl flex items-center justify-center font-black italic shadow-lg shadow-primary/10 mb-8 group-hover:scale-110 transition-transform">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v11m0 5l4.879-4.879m0 0a3 3 0 104.243-4.242 3 3 0 00-4.243 4.242z"></path></svg>
            </div>
            <p class="text-xs font-black uppercase tracking-widest text-slate-400 italic mb-2">Sedang Diproses</p>
            <h3 class="text-5xl font-black italic tracking-tighter text-dark leading-none">
                {{ $countProcessing }}
            </h3>
        </div>

        <!-- Shipping/Completed -->
        <div class="bg-white rounded-[2.5rem] p-10 border border-black/5 premium-shadow hover:-translate-y-2 transition-all group">
            <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-3xl flex items-center justify-center font-black italic shadow-lg shadow-amber-500/10 mb-8 group-hover:scale-110 transition-transform">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
            </div>
            <p class="text-xs font-black uppercase tracking-widest text-slate-400 italic mb-2">Terkirim / Selesai</p>
            <h3 class="text-5xl font-black italic tracking-tighter text-dark leading-none">
                {{ $countCompleted }}
            </h3>
        </div>
    </section>

    <!-- Priority Tasks List -->
    <section>
        <div class="flex items-center gap-6 mb-10">
            <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark shrink-0">Antrean Pesanan Skala Prioritas</h2>
            <div class="h-[2px] bg-slate-200 w-full rounded-full"></div>
        </div>

        <div class="bg-white rounded-[3rem] p-8 border border-black/5 premium-shadow overflow-hidden">

            @if($recentOrders->count() > 0)
                <div class="space-y-4">
                    @foreach($recentOrders as $order)
                        <div class="flex items-center justify-between p-6 rounded-3xl bg-slate-50 border border-slate-100 group hover:border-primary/30 hover:shadow-lg hover:bg-white transition-all">
                            <div class="flex items-center gap-6">
                                <div class="w-12 h-12 bg-white rounded-xl shadow-sm text-dark flex items-center justify-center font-black">
                                    #
                                </div>
                                <div>
                                    <h4 class="text-lg font-black italic uppercase text-dark tracking-tighter">{{ $order->order_number }}</h4>
                                    <p class="text-[10px] uppercase font-black tracking-widest text-slate-400 italic">{{ \Carbon\Carbon::parse($order->order_date)->translatedFormat('d M Y, H:i') }} • {{ count($order->items) }} Item</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-8">
                                <p class="text-lg font-black italic text-dark hidden md:block">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                
                                @php
                                    $statusColor = 'bg-slate-200 text-slate-500';
                                    $statusText = $order->status;
                                    if ($order->status == 'pending') { $statusColor = 'bg-amber-100 text-amber-600'; $statusText = 'Menunggu'; }
                                    if ($order->status == 'processing') { $statusColor = 'bg-blue-100 text-blue-600'; $statusText = 'Diproses'; }
                                    if ($order->status == 'shipping') { $statusColor = 'bg-purple-100 text-purple-600'; $statusText = 'Terkirim'; }
                                    if ($order->status == 'delivered') { $statusColor = 'bg-emerald-100 text-emerald-600'; $statusText = 'Selesai'; }
                                @endphp
                                
                                <span class="px-4 py-2 rounded-full text-[9px] font-black uppercase tracking-widest italic {{ $statusColor }}">{{ $statusText }}</span>
                                
                                <a href="{{ route('petugas.orders.show', $order) }}" class="px-6 py-3 bg-white border border-slate-200 rounded-full text-[10px] font-black uppercase tracking-widest text-dark hover:border-primary hover:text-primary transition-colors italic group-hover:shadow-md">
                                    Proses
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-16 text-center space-y-4">
                    <div class="w-20 h-20 bg-slate-100 text-slate-300 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 01-2-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <p class="font-black italic text-dark text-xl uppercase tracking-tighter">Bebas Tugas Sementara</p>
                    <p class="text-slate-400 font-bold italic tracking-tight text-sm">Tidak ada antrean pesanan baru untuk saat ini.</p>
                </div>
            @endif
        </div>
    </section>

</div>
@endsection
