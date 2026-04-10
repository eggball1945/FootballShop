@extends('petugas.layouts.petugas')

@section('title', 'Laporan Pembayaran')

@section('header_title')
    Laporan <br> <span class="text-primary tracking-normal uppercase italic">Pembayaran</span>
@endsection

@section('header_subtitle', 'Generate dan download laporan pembayaran dalam format PDF.')

@section('content')
<div class="space-y-10">

    {{-- Summary Cards --}}
    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <div class="bg-white rounded-[2.5rem] p-8 border border-black/5 premium-shadow hover:-translate-y-1 transition-all group">
            <div class="w-14 h-14 bg-primary/10 text-primary rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic mb-1">Total Pesanan</p>
            <h3 class="text-4xl font-black italic tracking-tighter text-dark leading-none">{{ $summary['total_orders'] }}</h3>
        </div>

        <div class="bg-white rounded-[2.5rem] p-8 border border-black/5 premium-shadow hover:-translate-y-1 transition-all group">
            <div class="w-14 h-14 bg-emerald-50 text-emerald-500 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <p class="text-[10px] font-black uppercase tracking-widest text-emerald-500 italic mb-1">Sudah Lunas ({{ $summary['count_paid'] }})</p>
            <h3 class="text-2xl font-black italic tracking-tighter text-dark leading-none">Rp {{ number_format($summary['total_paid'], 0, ',', '.') }}</h3>
        </div>

        <div class="bg-white rounded-[2.5rem] p-8 border border-black/5 premium-shadow hover:-translate-y-1 transition-all group">
            <div class="w-14 h-14 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <p class="text-[10px] font-black uppercase tracking-widest text-amber-500 italic mb-1">Menunggu Konfirmasi ({{ $summary['count_pending_confirmation'] }})</p>
            <h3 class="text-2xl font-black italic tracking-tighter text-dark leading-none">Rp {{ number_format($summary['total_pending_confirmation'], 0, ',', '.') }}</h3>
        </div>

        <div class="bg-white rounded-[2.5rem] p-8 border border-black/5 premium-shadow hover:-translate-y-1 transition-all group">
            <div class="w-14 h-14 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
            </div>
            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic mb-1">Belum Bayar ({{ $summary['count_pending'] }})</p>
            <h3 class="text-2xl font-black italic tracking-tighter text-dark leading-none">Rp {{ number_format($summary['total_pending'], 0, ',', '.') }}</h3>
        </div>
    </section>

    {{-- Filter & Actions --}}
    <div class="bg-white rounded-[3rem] p-10 premium-shadow space-y-8">
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
            <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark underline decoration-primary decoration-4 underline-offset-8">Filter & Download</h2>
            
            {{-- Download PDF Button --}}
            <a href="{{ route('petugas.reports.downloadPdf', request()->query()) }}" 
               class="inline-flex items-center gap-3 bg-gradient-to-r from-primary to-blue-700 text-white px-8 py-4 rounded-2xl font-black text-[11px] uppercase tracking-widest hover:shadow-2xl hover:shadow-primary/40 hover:-translate-y-1 transition-all group" id="btn-download-report-pdf">
                <svg class="w-5 h-5 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Download Laporan PDF
            </a>
        </div>

        <form action="{{ route('petugas.reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4" id="filter-form">
            {{-- Search --}}
            <div class="xl:col-span-2">
                <label class="text-[9px] font-black uppercase tracking-widest text-slate-400 italic mb-2 block">Cari Order / Nama</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="No. Order atau nama..." 
                       class="w-full bg-slate-50 border-2 border-slate-100 rounded-xl px-4 py-3 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all placeholder:text-slate-300" id="input-search">
            </div>

            {{-- Payment Status --}}
            <div>
                <label class="text-[9px] font-black uppercase tracking-widest text-slate-400 italic mb-2 block">Status Bayar</label>
                <select name="payment_status" class="w-full bg-slate-50 border-2 border-slate-100 rounded-xl px-4 py-3 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all" id="select-payment-status">
                    <option value="">Semua</option>
                    <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Lunas</option>
                    <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Belum Bayar</option>
                    <option value="pending_confirmation" {{ request('payment_status') == 'pending_confirmation' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                </select>
            </div>

            {{-- Date From --}}
            <div>
                <label class="text-[9px] font-black uppercase tracking-widest text-slate-400 italic mb-2 block">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" 
                       class="w-full bg-slate-50 border-2 border-slate-100 rounded-xl px-4 py-3 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all" id="input-date-from">
            </div>

            {{-- Date To --}}
            <div>
                <label class="text-[9px] font-black uppercase tracking-widest text-slate-400 italic mb-2 block">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" 
                       class="w-full bg-slate-50 border-2 border-slate-100 rounded-xl px-4 py-3 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all" id="input-date-to">
            </div>

            {{-- Filter Buttons --}}
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-primary text-white px-4 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-dark transition-all" id="btn-filter">
                    Filter
                </button>
                <a href="{{ route('petugas.reports.index') }}" class="bg-slate-100 text-slate-500 px-4 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-slate-200 transition-all" id="btn-reset-filter">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Orders Table --}}
    <div class="bg-white rounded-[3rem] p-10 premium-shadow space-y-6">
        <h2 class="text-xl font-black italic uppercase tracking-tighter text-dark underline decoration-primary decoration-4 underline-offset-8">Daftar Transaksi Pembayaran</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="table-payment-report">
                <thead>
                    <tr class="border-b-2 border-slate-100">
                        <th class="py-4 px-4 text-[9px] font-black text-slate-400 uppercase tracking-widest italic">No</th>
                        <th class="py-4 px-4 text-[9px] font-black text-slate-400 uppercase tracking-widest italic">Order</th>
                        <th class="py-4 px-4 text-[9px] font-black text-slate-400 uppercase tracking-widest italic">Pelanggan</th>
                        <th class="py-4 px-4 text-[9px] font-black text-slate-400 uppercase tracking-widest italic">Tanggal</th>
                        <th class="py-4 px-4 text-[9px] font-black text-slate-400 uppercase tracking-widest italic">Metode</th>
                        <th class="py-4 px-4 text-[9px] font-black text-slate-400 uppercase tracking-widest italic text-right">Total</th>
                        <th class="py-4 px-4 text-[9px] font-black text-slate-400 uppercase tracking-widest italic text-center">Status Bayar</th>
                        <th class="py-4 px-4 text-[9px] font-black text-slate-400 uppercase tracking-widest italic text-center">Status Order</th>
                        <th class="py-4 px-4 text-[9px] font-black text-slate-400 uppercase tracking-widest italic text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $index => $order)
                    <tr class="border-b border-slate-50 hover:bg-blue-50/30 transition-colors group">
                        <td class="py-4 px-4 text-xs font-bold text-slate-400">{{ $orders->firstItem() + $index }}</td>
                        <td class="py-4 px-4">
                            <span class="text-sm font-black italic text-dark">#{{ $order->order_number }}</span>
                        </td>
                        <td class="py-4 px-4">
                            <p class="text-xs font-bold text-dark uppercase">{{ $order->shipping_name ?? ($order->user->name ?? 'User') }}</p>
                            <p class="text-[10px] text-slate-400 font-medium">{{ $order->shipping_phone ?? '-' }}</p>
                        </td>
                        <td class="py-4 px-4 text-xs font-bold text-slate-500">{{ $order->created_at->format('d M Y') }}<br><span class="text-[10px] text-slate-300">{{ $order->created_at->format('H:i') }}</span></td>
                        <td class="py-4 px-4">
                            <span class="text-[10px] font-black uppercase tracking-widest italic {{ $order->payment_method === 'bank' ? 'text-primary' : 'text-amber-600' }}">
                                {{ $order->payment_method === 'bank' ? 'Transfer' : 'COD' }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-right">
                            <span class="text-sm font-black italic text-dark">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </td>
                        <td class="py-4 px-4 text-center">
                            @php
                                $payColor = match($order->payment_status) {
                                    'paid' => 'bg-emerald-100 text-emerald-700',
                                    'pending_confirmation' => 'bg-amber-100 text-amber-700',
                                    default => 'bg-slate-100 text-slate-500',
                                };
                                $payLabel = match($order->payment_status) {
                                    'paid' => 'LUNAS',
                                    'pending_confirmation' => 'MENUNGGU',
                                    default => 'BELUM BAYAR',
                                };
                            @endphp
                            <span class="px-3 py-1 text-[8px] font-black uppercase tracking-widest rounded-full {{ $payColor }}">{{ $payLabel }}</span>
                        </td>
                        <td class="py-4 px-4 text-center">
                            @php
                                $statusColor = match($order->status) {
                                    'pending' => 'bg-amber-100 text-amber-700',
                                    'processing' => 'bg-blue-100 text-blue-700',
                                    'shipping' => 'bg-purple-100 text-purple-700',
                                    'delivered' => 'bg-emerald-100 text-emerald-700',
                                    'cancelled' => 'bg-red-100 text-red-700',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                                $statusLabel = match($order->status) {
                                    'pending' => 'Menunggu',
                                    'processing' => 'Diproses',
                                    'shipping' => 'Terkirim',
                                    'delivered' => 'Selesai',
                                    'cancelled' => 'Batal',
                                    default => $order->status,
                                };
                            @endphp
                            <span class="px-3 py-1 text-[8px] font-black uppercase tracking-widest italic rounded-full {{ $statusColor }}">{{ $statusLabel }}</span>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <a href="{{ route('petugas.reports.downloadSinglePdf', $order) }}" 
                               class="inline-flex items-center gap-1.5 bg-primary/10 text-primary px-3 py-2 rounded-xl font-black text-[9px] uppercase tracking-widest hover:bg-primary hover:text-white transition-all" 
                               title="Download Invoice PDF" id="btn-download-invoice-{{ $order->id }}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Invoice
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="py-16 text-center">
                            <div class="space-y-4">
                                <div class="w-16 h-16 bg-slate-100 text-slate-300 rounded-full flex items-center justify-center mx-auto">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <p class="font-black italic text-slate-400 text-sm uppercase tracking-widest">Tidak ada data pembayaran ditemukan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>

</div>
@endsection
