@extends('admin.layouts.admin')

@section('title', 'Manajemen Produk')

@section('header_title')
    Manajemen <br> <span class="text-primary tracking-normal uppercase italic">Produk & Stok</span>
@endsection

@section('header_subtitle', 'Kelola inventaris barang, harga, dan ketersediaan stok Anda.')

@section('content')
<div class="space-y-10">
    @if(session('success'))
        <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl mb-4 italic font-bold">
            {{ session('success') }}
        </div>
    @endif

    <!-- ACTIONS & FILTERS -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="relative group">
                <input type="text" placeholder="Cari Produk..." class="bg-white border border-slate-200 rounded-2xl pl-12 pr-6 py-4 text-xs font-bold focus:outline-none focus:ring-4 focus:ring-primary/10 w-full sm:w-80 group-hover:border-primary/50 transition-all">
                <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <select class="bg-white border border-slate-200 rounded-2xl px-6 py-4 text-[10px] font-black uppercase italic tracking-widest focus:outline-none focus:ring-4 focus:ring-primary/10 hover:border-primary/50 transition-all cursor-pointer">
                <option>Semua Merek</option>
                <option>Nike</option>
                <option>Adidas</option>
                <option>Puma</option>
            </select>
        </div>
        
        <a href="{{ route('admin.products.create') }}" class="bg-primary text-white px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest italic hover:bg-dark hover:scale-105 transition-all shadow-xl shadow-primary/20 flex items-center gap-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            TAMBAH PRODUK BARU
        </a>
    </div>

    <!-- PRODUCT TABLE -->
    <div class="bg-white rounded-[3rem] overflow-hidden premium-shadow border border-slate-100">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] italic text-slate-400">Info Produk</th>
                    <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] italic text-slate-400">Merek & Kategori</th>
                    <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] italic text-slate-400 text-center">Stok</th>
                    <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] italic text-slate-400">Harga</th>
                    <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] italic text-slate-400 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($products as $product)
                <tr class="group hover:bg-slate-50/50 transition-colors">
                    <td class="px-10 py-8">
                        <div class="flex items-center gap-6">
                            <div class="w-16 h-16 rounded-2xl bg-slate-100 overflow-hidden border border-slate-200 shrink-0">
                                <img src="{{ $product->image ?? '/images/hero.png' }}" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h4 class="font-black italic text-dark text-sm group-hover:text-primary transition-colors">{{ $product->name }}</h4>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-1">ID: #PROD-{{ $product->id }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-10 py-8">
                        <div class="space-y-1">
                            <p class="text-[10px] font-black uppercase tracking-widest text-dark italic">{{ $product->brand }}</p>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest italic">{{ $product->category }}</p>
                        </div>
                    </td>
                    <td class="px-10 py-8">
                        <div class="flex flex-col items-center gap-2">
                            @if($product->stock > 10)
                                <span class="px-4 py-1.5 rounded-full bg-emerald-500/5 text-emerald-600 text-[10px] font-black uppercase tracking-widest italic">Tersedia: {{ $product->stock }}</span>
                            @elseif($product->stock > 0)
                                <span class="px-4 py-1.5 rounded-full bg-amber-500/5 text-amber-600 text-[10px] font-black uppercase tracking-widest italic">Menipis: {{ $product->stock }}</span>
                            @else
                                <span class="px-4 py-1.5 rounded-full bg-red-500/5 text-red-600 text-[10px] font-black uppercase tracking-widest italic">Habis terjual</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-10 py-8">
                        <p class="font-black italic text-dark text-sm">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </td>
                    <td class="px-10 py-8 text-right">
                        <div class="flex justify-end gap-3 opacity-0 group-hover:opacity-100 transition-all translate-x-4 group-hover:translate-x-0">
                            <a href="{{ route('admin.products.edit', $product) }}" class="p-3 bg-white border border-slate-100 rounded-xl text-slate-400 hover:text-primary hover:border-primary/30 transition-all shadow-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-3 bg-white border border-slate-100 rounded-xl text-slate-400 hover:text-red-500 hover:border-red-500/30 transition-all shadow-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination Mock -->
    <div class="flex items-center justify-center gap-4">
        <button class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:bg-primary hover:text-white transition-all shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </button>
        <span class="text-[10px] font-black uppercase tracking-widest text-dark italic bg-white px-6 py-3 rounded-2xl border border-slate-100">Hal 1 dari 1</span>
        <button class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:bg-primary hover:text-white transition-all shadow-sm opacity-50 cursor-not-allowed" disabled>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </button>
    </div>
</div>
@endsection
