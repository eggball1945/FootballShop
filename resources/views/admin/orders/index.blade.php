@extends('admin.layouts.admin')

@section('title', 'Pesanan Masuk')

@section('header_title')
    Pesanan <br> <span class="text-primary tracking-normal uppercase italic">Masuk</span>
@endsection

@section('header_subtitle', 'Pantau dan kelola pesanan pelanggan dengan mudah.')

@section('content')
<div class="bg-white rounded-[3rem] p-12 premium-shadow space-y-10">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark underline decoration-primary decoration-4 underline-offset-8">Daftar Pesanan</h2>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-xl mb-4 italic font-bold">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b-2 border-slate-100">
                    <th class="py-4 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Order Number</th>
                    <th class="py-4 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Pelanggan</th>
                    <th class="py-4 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Tanggal</th>
                    <th class="py-4 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Total Harga</th>
                    <th class="py-4 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Status</th>
                    <th class="py-4 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest italic text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr class="border-b border-slate-50 hover:bg-slate-50 transition-colors group">
                    <td class="py-4 px-6 text-sm font-bold italic text-dark">#{{ $order->order_number }}</td>
                    <td class="py-4 px-6 text-xs font-bold text-slate-500 uppercase">{{ $order->shipping_name ?? ($order->user->name ?? 'User') }}</td>
                    <td class="py-4 px-6 text-xs font-bold text-slate-500">{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td class="py-4 px-6 text-sm font-black text-primary italic">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        <div class="mt-2">
                            @php
                                $payColor = match($order->payment_status) {
                                    'paid' => 'bg-emerald-100 text-emerald-700',
                                    'pending_confirmation' => 'bg-amber-100 text-amber-700 animate-pulse',
                                    default => 'bg-slate-100 text-slate-500',
                                };
                                $payLabel = match($order->payment_status) {
                                    'paid' => 'LUNAS',
                                    'pending_confirmation' => 'MENUNGGU KONFIRMASI',
                                    default => 'BELUM BAYAR',
                                };
                            @endphp
                            <span class="px-2 py-1 text-[8px] font-black uppercase tracking-widest rounded-md {{ $payColor }}">
                                {{ $payLabel }}
                            </span>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        @php
                            $statusColor = match($order->status) {
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'paid' => 'bg-blue-100 text-blue-700',
                                'shipped' => 'bg-purple-100 text-purple-700',
                                'completed' => 'bg-green-100 text-green-700',
                                'cancelled' => 'bg-red-100 text-red-700',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <span class="px-3 py-1 text-[10px] font-black uppercase tracking-widest italic rounded-full {{ $statusColor }}">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-right">
                        <a href="{{ route('admin.orders.show', $order) }}" class="inline-block bg-primary/10 text-primary px-4 py-2 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-primary hover:text-white transition-all">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-10 text-center text-slate-400 text-xs font-bold italic uppercase tracking-widest">Belum ada pesanan masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</div>
@endsection
