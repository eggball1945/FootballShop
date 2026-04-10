@extends('admin.layouts.admin')

@section('title', 'Detail Pesanan')

@section('header_title')
    Detail <br> <span class="text-primary tracking-normal uppercase italic">Pesanan</span>
@endsection

@section('header_subtitle', 'Informasi lengkap pesanan #' . $order->order_number)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-8">
        <div class="bg-white rounded-[3rem] p-12 premium-shadow space-y-8">
            <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark underline decoration-primary decoration-4 underline-offset-8">Daftar Produk</h2>
            
            <div class="space-y-6">
                @foreach($order->items as $item)
                <div class="flex items-center gap-6 p-4 rounded-3xl border-2 border-slate-50 hover:border-primary/20 transition-all">
                    <img src="{{ asset($item->image) }}" alt="{{ $item->product_name }}" class="w-20 h-20 object-cover rounded-2xl bg-slate-100 shadow-sm">
                    <div class="flex-1">
                        <h3 class="text-lg font-black italic text-dark uppercase leading-none">{{ $item->product_name }}</h3>
                        <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mt-1">{{ $item->brand }} • {{ $item->category }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">{{ $item->quantity }}x</p>
                        <p class="text-sm font-black italic text-primary">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="pt-6 border-t-2 border-slate-100 flex justify-between items-center">
                <span class="text-xs font-black text-slate-400 uppercase tracking-widest italic">Total Pembayaran</span>
                <span class="text-2xl font-black italic text-dark">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <div class="space-y-8">
        <div class="bg-white rounded-[2.5rem] p-10 premium-shadow space-y-6">
            <h3 class="text-sm font-black italic uppercase tracking-widest text-dark border-b-2 border-slate-100 pb-4">Info Pelanggan</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Akun Member</p>
                    <p class="text-sm font-bold text-dark">{{ $order->user->name ?? 'User' }} ({{ $order->user->email ?? '-' }})</p>
                </div>
                <div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Waktu Pesanan</p>
                    <p class="text-sm font-bold text-dark">{{ $order->created_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] p-10 premium-shadow space-y-6 border-t-8 border-primary">
            <h3 class="text-sm font-black italic uppercase tracking-widest text-dark border-b-2 border-slate-100 pb-4">Detail Pengiriman</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Penerima</p>
                    <p class="text-sm font-bold text-dark uppercase">{{ $order->shipping_name }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">No. Telepon</p>
                    <p class="text-sm font-bold text-dark">{{ $order->shipping_phone }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Alamat</p>
                    <p class="text-sm font-bold text-dark italic leading-relaxed">{{ $order->shipping_address }}</p>
                </div>
                <div class="pt-4 border-t border-slate-50">
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Metode Pembayaran</p>
                    <p class="text-sm font-black italic text-primary uppercase">{{ $order->payment_method === 'bank' ? 'Transfer Bank' : 'COD' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] p-10 premium-shadow space-y-6">
            <h3 class="text-sm font-black italic uppercase tracking-widest text-dark border-b-2 border-slate-100 pb-4">Status Pembayaran</h3>
            
            @if($order->payment_status === 'pending_confirmation')
                <div class="bg-amber-50 p-6 rounded-3xl border border-amber-100 space-y-6">
                    <p class="text-[10px] font-black uppercase tracking-widest text-amber-600 italic leading-snug">Pelanggan mengklaim telah melakukan pembayaran.</p>
                    
                    @if($order->payment_proof)
                        <div class="space-y-3">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Bukti Pembayaran:</p>
                            <a href="{{ asset($order->payment_proof) }}" target="_blank" class="block rounded-2xl overflow-hidden border-2 border-amber-200 hover:border-amber-400 transition-all">
                                <img src="{{ asset($order->payment_proof) }}" alt="Bukti Pembayaran" class="w-full h-auto object-cover">
                            </a>
                            <p class="text-[8px] text-amber-600/50 italic font-bold uppercase text-center">Klik gambar untuk memperbesar</p>
                        </div>
                    @endif

                    <form action="{{ route('admin.orders.confirmPayment', $order) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-emerald-500 text-white px-6 py-4 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-500/20">
                            KONFIRMASI PEMBAYARAN
                        </button>
                    </form>
                </div>
            @else
                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Status Saat Ini</span>
                    @php
                        $payColor = $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-500';
                        $payLabel = $order->payment_status === 'paid' ? 'SUDAH LUNAS' : 'BELUM BAYAR';
                    @endphp
                    <span class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest {{ $payColor }}">{{ $payLabel }}</span>
                </div>
            @endif
        </div>
        <div class="bg-white rounded-[2.5rem] p-10 premium-shadow space-y-6">
            <h3 class="text-sm font-black italic uppercase tracking-widest text-dark border-b-2 border-slate-100 pb-4">Status Pesanan</h3>
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded-lg text-xs font-bold italic mb-4">
                    {{ session('success') }}
                </div>
            @endif
            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <select name="status" class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-5 py-3 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all uppercase tracking-tight">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>MENUNGGU (PENDING)</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>DIPROSES (PROCESSING)</option>
                    <option value="shipping" {{ $order->status == 'shipping' ? 'selected' : '' }}>TERKIRIM (SHIPPING)</option>
                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>SELESAI (DELIVERED)</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>DIBATALKAN (CANCELLED)</option>
                </select>
                <button type="submit" class="w-full bg-primary text-white px-6 py-4 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-dark transition-all shadow-lg shadow-primary/30">
                    Update Status
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
