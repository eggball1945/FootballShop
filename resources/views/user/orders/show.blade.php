@extends('user.layouts.user')

@section('title', 'Lacak Pesanan - ' . $order->order_number)

@section('content')
<div class="bg-white min-h-screen py-20 px-6 md:px-12">
    <div class="max-w-5xl mx-auto">
        
        <!-- HEADER -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-16">
            <div class="space-y-4">
                <nav class="flex items-center gap-4 text-[10px] font-black uppercase tracking-[0.3em] italic text-slate-400">
                    <a href="{{ route('user.orders') }}" class="hover:text-primary transition-colors">PESANAN SAYA</a>
                    <span class="w-1 h-1 bg-slate-200 rounded-full"></span>
                    <span class="text-primary tracking-normal uppercase italic">DETAIL PELACAKAN</span>
                </nav>
                <h1 class="text-5xl md:text-7xl font-black italic uppercase tracking-tighter text-dark leading-none">STATUS <br> <span class="text-primary">PESANAN</span></h1>
            </div>
            <div class="text-right">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic mb-1">Nomor Pesanan</p>
                <h2 class="text-2xl font-black italic text-dark uppercase tracking-tighter leading-none">{{ $order->order_number }}</h2>
            </div>
        </div>

        <!-- TRACKING TIMELINE -->
        <div class="bg-slate-50 rounded-[3rem] p-12 mb-16 border border-slate-100 premium-shadow">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
                <!-- Connector Line (Desktop) -->
                <div class="absolute top-6 left-0 right-0 h-1 bg-slate-200 hidden md:block z-0 mx-12"></div>
                
                @php
                    $statuses = [
                        'pending' => ['label' => 'Menunggu', 'icon' => 'M', 'desc' => 'Pesanan telah diterima'],
                        'processing' => ['label' => 'Diproses', 'icon' => 'P', 'desc' => 'Sedang dalam penyiapan'],
                        'shipping' => ['label' => 'Dikirim', 'icon' => 'S', 'desc' => 'Dalam perjalanan ke lokasi'],
                        'delivered' => ['label' => 'Selesai', 'icon' => 'D', 'desc' => 'Pesanan telah sampai']
                    ];
                    
                    $currentIdx = array_search($order->status, array_keys($statuses));
                    if ($currentIdx === false) $currentIdx = -1; // handles cancelled or others
                @endphp

                @foreach($statuses as $key => $info)
                    @php 
                        $idx = array_search($key, array_keys($statuses));
                        $isCompleted = $idx <= $currentIdx;
                        $isActive = $idx === $currentIdx;
                    @endphp
                    <div class="relative z-10 flex flex-col items-center text-center space-y-4">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-black italic transition-all duration-500 {{ $isCompleted ? 'bg-primary text-white shadow-xl shadow-primary/30' : 'bg-white text-slate-300 border border-slate-100' }} {{ $isActive ? 'scale-125 ring-4 ring-primary/20' : '' }}">
                            {{ $info['icon'] }}
                        </div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-black uppercase tracking-widest italic {{ $isCompleted ? 'text-dark' : 'text-slate-400' }}">{{ $info['label'] }}</p>
                            <p class="text-[9px] font-bold text-slate-400 uppercase italic tracking-tight">{{ $info['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            <!-- LEFT: ITEMS -->
            <div class="lg:col-span-7 space-y-12">
                <section class="space-y-8">
                    <div class="flex items-center gap-6">
                        <h3 class="text-xl font-black italic uppercase tracking-tighter text-dark shrink-0">Item Pesanan</h3>
                        <div class="h-[2px] bg-slate-100 w-full rounded-full"></div>
                    </div>

                    <div class="space-y-6">
                        @foreach($order->items as $item)
                        <div class="flex items-center gap-6 p-6 bg-white rounded-3xl border border-slate-100 hover:border-primary/20 transition-colors">
                            <div class="w-20 h-20 bg-slate-50 rounded-2xl overflow-hidden shrink-0 border border-slate-100">
                                <img src="{{ asset($item->image) }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </div>
                            <div class="flex-1">
                                <h4 class="font-black italic text-dark uppercase tracking-tight">{{ $item->product_name }}</h4>
                                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Qty: {{ $item->quantity }} • {{ $item->brand }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-black italic text-dark tracking-tight">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>

                <div class="bg-dark rounded-[3rem] p-10 flex items-center justify-between text-white">
                    <div class="space-y-1">
                        <p class="text-[10px] font-black uppercase tracking-widest italic text-white/40">Metode Pembayaran</p>
                        <p class="font-black italic uppercase tracking-tighter">{{ $order->payment_method === 'bank' ? 'Transfer Bank' : 'COD' }}</p>
                    </div>
                    <div class="text-right space-y-1">
                        <p class="text-[10px] font-black uppercase tracking-widest italic text-white/40">Total Dibayar</p>
                        <p class="text-3xl font-black italic text-primary tracking-tighter leading-none">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <!-- RIGHT: SHIPPING INFO -->
            <aside class="lg:col-span-5 space-y-10">
                <section class="space-y-8">
                    <div class="flex items-center gap-6">
                        <h3 class="text-xl font-black italic uppercase tracking-tighter text-dark shrink-0">Informasi Pengiriman</h3>
                        <div class="h-[2px] bg-slate-100 w-full rounded-full"></div>
                    </div>

                    <div class="bg-slate-50 rounded-[3rem] p-10 border border-slate-100 space-y-8">
                        <div class="space-y-2">
                            <p class="text-[10px] font-black uppercase tracking-widest italic text-slate-400">Penerima</p>
                            <p class="text-lg font-black italic text-dark uppercase tracking-tight">{{ $order->shipping_name }}</p>
                        </div>
                        <div class="space-y-2">
                            <p class="text-[10px] font-black uppercase tracking-widest italic text-slate-400">Nomor Telepon</p>
                            <p class="font-black italic text-dark uppercase tracking-tight">{{ $order->shipping_phone }}</p>
                        </div>
                        <div class="space-y-4 pt-6 border-t border-slate-200">
                            <div class="flex items-start gap-4">
                                <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-slate-400 border border-slate-100 shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <p class="text-sm font-bold italic text-slate-500 leading-relaxed">{{ $order->shipping_address }}</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- PAYMENT STATUS & CONFIRMATION -->
                <div class="bg-white rounded-[2.5rem] p-10 border border-slate-100 space-y-6 premium-shadow">
                    <h3 class="text-sm font-black italic uppercase tracking-widest text-dark border-b-2 border-slate-100 pb-4">Status Pembayaran</h3>
                    
                    @if(session('success'))
                        <div class="bg-emerald-50 text-emerald-700 p-4 rounded-2xl text-[10px] font-black italic mb-4 uppercase tracking-widest leading-relaxed">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($order->payment_method === 'bank')
                        @if($order->payment_status === 'unpaid')
                            <div class="space-y-4">
                                <form action="{{ route('user.orders.uploadPaymentProof', $order) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                    @csrf
                                    <div class="space-y-4">
                                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic leading-none">Upload Bukti Transfer</p>
                                        <div class="relative group">
                                            <input type="file" name="payment_proof" id="payment_proof" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                            <div class="w-full bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl p-6 flex flex-col items-center justify-center gap-2 group-hover:border-primary group-hover:bg-primary/5 transition-all">
                                                <svg class="w-8 h-8 text-slate-400 group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                <span class="text-[10px] font-black uppercase tracking-widest text-slate-500 group-hover:text-primary" id="file-name-display">Pilih Foto Bukti</span>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="w-full bg-primary text-white py-5 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-dark transition-all text-center italic shadow-xl shadow-primary/20">
                                        UNGGAH & KONFIRMASI
                                    </button>
                                </form>
                                <script>
                                    document.getElementById('payment_proof').addEventListener('change', function(e) {
                                        const fileName = e.target.files[0] ? e.target.files[0].name : 'Pilih Foto Bukti';
                                        document.getElementById('file-name-display').innerText = fileName;
                                    });
                                </script>
                            </div>
                        @elseif($order->payment_status === 'pending_confirmation')
                            <div class="bg-amber-50 p-6 rounded-3xl border border-amber-100 space-y-2">
                                <div class="flex items-center gap-2">
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                                    </span>
                                    <p class="text-[10px] font-black uppercase tracking-widest text-amber-600 italic">Menunggu Verifikasi</p>
                                </div>
                                <p class="text-[9px] font-bold text-amber-600/70 uppercase italic leading-tight">Admin sedang mengecek mutasi pembayaran Anda. Mohon tunggu sejenak.</p>
                            </div>
                        @else
                            <div class="flex items-center justify-between p-4 bg-emerald-50 border border-emerald-100 rounded-2xl">
                                <span class="text-[10px] font-black text-emerald-700 uppercase tracking-widest italic">STATUS</span>
                                <span class="px-4 py-1.5 bg-emerald-500 text-white text-[9px] font-black rounded-full uppercase tracking-widest italic">LUNAS</span>
                            </div>
                        @endif
                    @else
                        <div class="flex items-center justify-between p-4 bg-slate-50 border border-slate-100 rounded-2xl">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">BAYAR DI TEMPAT</span>
                            <span class="px-4 py-1.5 bg-dark text-white text-[9px] font-black rounded-full uppercase tracking-widest italic">COD</span>
                        </div>
                    @endif
                </div>

                <div class="p-8 bg-primary/5 rounded-[2.5rem] border border-primary/10">
                    <p class="text-[10px] text-center font-black uppercase tracking-widest italic text-primary">Butuh bantuan pengiriman? Hubungi Support Elite.</p>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection
