@extends('user.layouts.user')

@section('title', $categoryName . ' - FootballShop')

@section('content')
<div class="max-w-7xl mx-auto px-6 md:px-12 py-20">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-20 gap-8">
        <div class="space-y-4">
            <nav class="flex items-center gap-4 text-[10px] font-black uppercase tracking-[0.2em] italic text-slate-400">
                <a href="{{ route('categories.index') }}" class="hover:text-primary transition-colors">KATEGORI</a>
                <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                <span class="text-primary truncate">{{ strtoupper($type) }}</span>
            </nav>
            <h1 class="text-5xl md:text-7xl font-black italic uppercase tracking-tighter text-dark leading-none">{{ $categoryName }}</h1>
            <p class="text-slate-400 font-bold italic tracking-tight">Koleksi terpilih untuk kriteria {{ strtolower($categoryName) }}.</p>
        </div>
        
        <div class="flex gap-4">
            <button class="bg-slate-50 border border-slate-100 px-8 py-4 rounded-full text-[10px] font-black uppercase tracking-widest italic hover:bg-white premium-shadow transition-all">Filter</button>
            <button class="bg-dark text-white px-8 py-4 rounded-full text-[10px] font-black uppercase tracking-widest italic hover:scale-105 transition-all">Urutkan</button>
        </div>
    </div>

    @if(count($products) > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
        @foreach($products as $product)
        <div class="group space-y-6">
            <div class="relative aspect-[3/4] rounded-[3rem] overflow-hidden bg-slate-50 border border-black/5 premium-shadow hover:-translate-y-2 transition-all duration-700">
                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000 grayscale group-hover:grayscale-0 opacity-80 group-hover:opacity-100">
                <div class="absolute inset-0 bg-primary/20 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center gap-4 backdrop-blur-[2px]">
                    <form action="{{ route('cart.add') }}" method="POST" class="transform translate-y-8 group-hover:translate-y-0 transition-transform duration-500">
                        @csrf
                        <input type="hidden" name="name" value="{{ $product['name'] }}">
                        <input type="hidden" name="price" value="{{ is_numeric($product['price']) ? $product['price'] : preg_replace('/[^0-9]/', '', $product['price']) }}">
                        <input type="hidden" name="brand" value="{{ $product['brand'] ?? '' }}">
                        <input type="hidden" name="category" value="{{ $product['category'] ?? '' }}">
                        <input type="hidden" name="image" value="{{ current(explode('?', $product['image'])) }}">
                        <button type="submit" class="bg-primary text-white px-8 py-3 rounded-full font-black text-[10px] uppercase tracking-widest shadow-lg shadow-primary/30 hover:bg-white hover:text-primary transition-all">Tambah Ke Keranjang</button>
                    </form>
                    <button class="bg-dark text-white px-8 py-3 rounded-full font-black text-[10px] uppercase tracking-widest transform translate-y-8 group-hover:translate-y-0 transition-transform duration-500 delay-75">Lihat Detail</button>
                </div>
            </div>
            <div class="space-y-2 px-2 text-center">
                <p class="text-[10px] text-slate-400 uppercase font-black tracking-[0.2em] italic">{{ $product['category'] }}</p>
                <h3 class="font-black text-xl italic leading-none text-dark">{{ $product['name'] }}</h3>
                <p class="text-primary font-black text-lg italic tracking-tighter">{{ $product['price'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="flex flex-col items-center justify-center py-40 space-y-10 bg-slate-50/50 rounded-[4rem] border border-dashed border-slate-200">
        <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center premium-shadow">
            <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 01-2-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
        </div>
        <div class="text-center space-y-3">
            <h3 class="text-2xl font-black italic text-dark uppercase tracking-tighter">Tidak Ada Produk</h3>
            <p class="text-slate-400 font-bold italic tracking-tight">Koleksi untuk "{{ $categoryName }}" akan segera diperbarui secara eksklusif.</p>
        </div>
        <a href="{{ route('categories.index') }}" class="bg-primary text-white px-10 py-4 rounded-full font-black text-[10px] uppercase tracking-widest italic hover:bg-dark transition-all">Kembali ke Kategori</a>
    </div>
    @endif
</div>

<style>
    .premium-shadow {
        box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.05);
    }
    .premium-shadow:hover {
        box-shadow: 0 30px 60px -20px rgba(0, 119, 255, 0.1);
    }
</style>
@endsection
