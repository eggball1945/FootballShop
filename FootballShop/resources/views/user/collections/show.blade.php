@extends('user.layouts.user')

@section('title', $collectionName . ' - FootballShop Collection')

@section('content')
<!-- HERO SECTION -->
<div class="relative bg-dark min-h-[60vh] flex items-center overflow-hidden premium-shadow">
    <div class="absolute inset-0">
        <img src="/images/hero.png" alt="{{ $collectionName }}" class="w-full h-full object-cover grayscale opacity-30">
        <div class="absolute inset-0 bg-gradient-to-r from-dark via-dark/80 to-transparent"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-6 md:px-12 z-10 w-full space-y-6">
        <nav class="flex items-center gap-4 text-[10px] font-black uppercase tracking-[0.3em] italic text-slate-400">
            <a href="{{ route('collections.index') }}" class="hover:text-primary transition-colors">Koleksi</a>
            <span class="w-1 h-1 bg-slate-500 rounded-full"></span>
            <span class="text-primary truncate">{{ $slug }}</span>
        </nav>
        <span class="inline-block px-5 py-2 border border-primary text-primary text-[8px] font-black uppercase tracking-[0.3em] italic rounded-full shadow-[0_0_15px_rgba(0,119,255,0.3)]">Signature Series</span>
        <h1 class="text-5xl md:text-8xl font-black italic uppercase tracking-tighter text-white leading-none max-w-3xl">{{ $collectionName }}</h1>
        <p class="text-slate-300 font-bold italic tracking-tight text-lg max-w-xl leading-relaxed">{{ $collectionDesc }}</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 md:px-12 py-20">
    <div class="flex items-center justify-between mb-16">
        <h2 class="text-3xl font-black italic uppercase tracking-tighter text-dark border-l-8 border-primary pl-6">Lineup Produk</h2>
        <p class="text-[10px] font-black uppercase tracking-[0.2em] italic text-slate-400">Menampilkan {{ count($products) }} Koleksi</p>
    </div>

    @if(count($products) > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
        @foreach($products as $product)
        <div class="group space-y-6">
            <div class="relative aspect-[3/4] rounded-[3rem] overflow-hidden bg-slate-50 border border-black/5 premium-shadow hover:-translate-y-2 transition-all duration-700">
                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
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
                    <button class="bg-dark text-white px-8 py-3 rounded-full font-black text-[10px] uppercase tracking-widest transform translate-y-8 group-hover:translate-y-0 transition-transform duration-500 delay-75">Detail</button>
                </div>
            </div>
            <div class="space-y-2 px-2 text-center">
                <p class="text-[10px] text-slate-400 uppercase font-black tracking-[0.2em] italic">{{ $product['brand'] }}</p>
                <h3 class="font-black text-xl italic leading-none text-dark">{{ $product['name'] }}</h3>
                <p class="text-primary font-black text-lg italic tracking-tighter">Rp {{ number_format(is_numeric($product['price']) ? $product['price'] : preg_replace('/[^0-9]/', '', $product['price']), 0, ',', '.') }}</p>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="flex flex-col items-center justify-center py-40 space-y-10 bg-slate-50/50 rounded-[4rem] border border-dashed border-slate-200">
        <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center premium-shadow">
            <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
        </div>
        <div class="text-center space-y-3">
            <h3 class="text-2xl font-black italic text-dark uppercase tracking-tighter">Dalam Persiapan</h3>
            <p class="text-slate-400 font-bold italic tracking-tight">Koleksi ini sedang dalam proses manufaktur. Segera hadir.</p>
        </div>
    </div>
    @endif
</div>

<style>
    .premium-shadow {
        box-shadow: 0 30px 60px -20px rgba(0, 0, 0, 0.15);
    }
</style>
@endsection
