@extends('admin.layouts.admin')

@section('title', 'Laporan Penjualan')

@section('header_title')
    Laporan <br> <span class="text-primary tracking-normal uppercase italic">Penjualan</span>
@endsection

@section('header_subtitle', 'Ringkasan transaksi dan pendapatan sukses.')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
    <div class="bg-white p-8 rounded-[2.5rem] space-y-6 premium-shadow transform hover:-translate-y-1 transition-all border-b-4 border-green-500">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic leading-none">Total Pendapatan (Sukses)</p>
        <h3 class="text-3xl font-black italic text-dark tracking-tighter leading-none">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-green-500 animate-ping"></span>
            <span class="inline-block text-[10px] font-black text-green-500 italic uppercase tracking-widest">Verified</span>
        </div>
    </div>
    <div class="bg-white p-8 rounded-[2.5rem] space-y-6 premium-shadow transform hover:-translate-y-1 transition-all border-b-4 border-primary">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic leading-none">Total Item Terjual</p>
        <h3 class="text-3xl font-black italic text-dark tracking-tighter leading-none">{{ $totalItemsSold }} Pcs</h3>
        <span class="inline-block text-[10px] font-black text-primary italic uppercase tracking-widest">Produk Laku</span>
    </div>
</div>

<div class="bg-white rounded-[3rem] p-12 premium-shadow space-y-10">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark underline decoration-primary decoration-4 underline-offset-8">Histori Penjualan</h2>
        <button onclick="window.print()" class="bg-dark text-white px-6 py-3 rounded-full font-black text-[10px] uppercase tracking-widest hover:bg-primary transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Print
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b-2 border-slate-100">
                    <th class="py-4 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Order Number</th>
                    <th class="py-4 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Pelanggan</th>
                    <th class="py-4 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Tanggal/Waktu</th>
                    <th class="py-4 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Total Harga</th>
                    <th class="py-4 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($completedOrders as $order)
                <tr class="border-b border-slate-50 hover:bg-slate-50 transition-colors">
                    <td class="py-4 px-6 text-sm font-bold italic text-dark">#{{ $order->order_number }}</td>
                    <td class="py-4 px-6 text-xs font-bold text-slate-500 uppercase">{{ $order->user->name ?? 'User' }}</td>
                    <td class="py-4 px-6 text-xs font-bold text-slate-500">{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td class="py-4 px-6 text-sm font-black text-green-600 italic">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="py-4 px-6">
                        <span class="px-3 py-1 text-[10px] font-black uppercase tracking-widest italic rounded-full bg-green-100 text-green-700">
                            {{ $order->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-10 text-center text-slate-400 text-xs font-bold italic uppercase tracking-widest">Belum ada data penjualan tercatat.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
