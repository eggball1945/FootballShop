@extends('user.layouts.user')

@section('title', 'Toko Perlengkapan Elite - FootballShop')

@section('content')
<div class="bg-white min-h-screen">
    <!-- SHOP HEADER -->
    <div class="relative bg-dark py-24 overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute inset-0 bg-gradient-to-b from-primary/30 to-transparent"></div>
            <img src="/images/hero.png" class="w-full h-full object-cover grayscale" alt="Background">
        </div>
        <div class="relative max-w-7xl mx-auto px-6 md:px-12 text-center space-y-6">
            <nav class="flex justify-center items-center gap-4 text-[10px] font-black uppercase tracking-[0.3em] italic text-slate-400 mb-8">
                <a href="/" class="hover:text-primary transition-colors">BERANDA</a>
                <span class="w-1 h-1 bg-slate-600 rounded-full"></span>
                <span class="text-primary">TOKO ELITE</span>
            </nav>
            <h1 class="text-5xl md:text-8xl font-black italic uppercase tracking-tighter text-white leading-none">
                KOLEKSI <span class="text-primary">PROFESIONAL</span>
            </h1>
            <p class="max-w-2xl mx-auto text-slate-400 font-bold italic tracking-tight text-lg">
                Jelajahi perlengkapan sepak bola kelas dunia yang dirancang untuk performa tertinggi di lapangan.
            </p>
        </div>
    </div>

    <!-- MAIN SHOP AREA -->
    <div class="max-w-7xl mx-auto px-6 md:px-12 py-20">
        <div class="flex flex-col lg:flex-row gap-16">
            <!-- SIDEBAR FILTERS -->
            <aside class="lg:w-64 shrink-0 space-y-12">
                <!-- Search -->
                <div class="space-y-4">
                    <h3 class="text-xs font-black uppercase tracking-[0.2em] italic text-dark border-l-4 border-primary pl-4">Cari Produk</h3>
                    <div class="relative">
                        <input type="text" placeholder="Cari..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 text-xs font-bold focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all">
                        <svg class="absolute right-5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="space-y-6">
                    <h3 class="text-xs font-black uppercase tracking-[0.2em] italic text-dark border-l-4 border-primary pl-4">Kategori</h3>
                    <div class="flex flex-col gap-3">
                        <a href="{{ route('shop.index') }}" class="text-sm font-bold italic transition-all {{ !request('category') ? 'text-primary' : 'text-slate-400 hover:text-dark' }}">Semua Kategori</a>
                        @foreach($categories as $cat)
                        <a href="{{ route('shop.index', array_merge(request()->query(), ['category' => $cat])) }}" 
                           class="text-sm font-bold italic transition-all {{ request('category') == $cat ? 'text-primary translate-x-2' : 'text-slate-400 hover:text-dark hover:translate-x-2' }}">
                            {{ $cat }}
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Brand Filter -->
                <div class="space-y-6">
                    <h3 class="text-xs font-black uppercase tracking-[0.2em] italic text-dark border-l-4 border-primary pl-4">Merek</h3>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach($brands as $brand)
                        <a href="{{ route('shop.index', array_merge(request()->query(), ['brand' => $brand['slug']])) }}" 
                           class="px-4 py-3 rounded-xl border {{ request('brand') == $brand['slug'] ? 'bg-primary text-white border-primary' : 'bg-white border-slate-100 text-slate-400 hover:border-primary hover:text-primary' }} text-[10px] font-black uppercase tracking-widest text-center transition-all">
                            {{ $brand['name'] }}
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Size Filter -->
                <div class="space-y-6">
                    <h3 class="text-xs font-black uppercase tracking-[0.2em] italic text-dark border-l-4 border-primary pl-4">Ukuran (EUR)</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($sizes as $size)
                        <a href="{{ route('shop.index', array_merge(request()->query(), ['size' => $size])) }}" 
                           class="w-10 h-10 rounded-lg border flex items-center justify-center text-[10px] font-black italic transition-all {{ request('size') == $size ? 'bg-dark text-white border-dark' : 'bg-white border-slate-100 text-slate-400 hover:border-primary hover:text-primary' }}">
                            {{ $size }}
                        </a>
                        @endforeach
                    </div>
                </div>
            </aside>

            <!-- PRODUCT GRID -->
            <div class="flex-1 space-y-12">
                <!-- Toolbar -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pb-8 border-b border-slate-100">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] italic text-slate-400">Menampilkan <span class="text-dark">{{ count($products) }}</span> Produk Pilihan</p>
                    
                    <div class="flex items-center gap-4">
                        <span class="text-[10px] font-black uppercase tracking-[0.2em] italic text-slate-400">Urutkan:</span>
                        <select onchange="window.location.href=this.value" class="bg-slate-50 border-none rounded-full px-8 py-3 text-[10px] font-black uppercase tracking-widest italic text-dark focus:ring-2 focus:ring-primary/20 appearance-none cursor-pointer">
                            <option value="{{ route('shop.index', array_merge(request()->query(), ['sort' => 'newest'])) }}" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="{{ route('shop.index', array_merge(request()->query(), ['sort' => 'price_low'])) }}" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="{{ route('shop.index', array_merge(request()->query(), ['sort' => 'price_high'])) }}" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                        </select>
                    </div>
                </div>

                @if(count($products) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-12">
                    @foreach($products as $product)
                    <div class="group space-y-6">
                        <div class="relative aspect-[3/4] rounded-[3rem] overflow-hidden bg-slate-50 border border-black/5 premium-shadow hover:-translate-y-3 transition-all duration-700 group">
                            <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                            
                            <!-- Badges -->
                            <div class="absolute top-8 left-8 flex flex-col gap-2">
                                <span class="bg-white/90 backdrop-blur-sm text-dark text-[8px] font-black px-4 py-2 rounded-full uppercase tracking-[0.2em] italic shadow-sm">{{ strtoupper($product['brand']) }}</span>
                                @if($loop->first)
                                <span class="bg-primary text-white text-[8px] font-black px-4 py-2 rounded-full uppercase tracking-[0.2em] italic shadow-lg shadow-primary/20">Elite Pick</span>
                                @endif
                            </div>

                            <!-- Hover Overlay -->
                            <div class="absolute inset-0 bg-dark/40 opacity-0 group-hover:opacity-100 transition-all duration-500 flex items-center justify-center backdrop-blur-sm">
                                <div class="space-y-3 translate-y-12 group-hover:translate-y-0 transition-transform duration-500 w-full px-12">
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="name" value="{{ $product['name'] }}">
                                        <input type="hidden" name="price" value="{{ is_numeric($product['price']) ? $product['price'] : preg_replace('/[^0-9]/', '', $product['price']) }}">
                                        <input type="hidden" name="brand" value="{{ $product['brand'] ?? '' }}">
                                        <input type="hidden" name="category" value="{{ $product['category'] ?? '' }}">
                                        <input type="hidden" name="image" value="{{ current(explode('?', $product['image'])) }}">
                                        <button type="submit" class="w-full bg-primary text-white py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-white hover:text-primary transition-all shadow-xl shadow-primary/20">Tambah Ke Keranjang</button>
                                    </form>
                                    <button class="w-full bg-white text-dark py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-dark hover:text-white transition-all">Detail Lengkap</button>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-2 px-4 text-center">
                            <p class="text-[10px] text-slate-400 uppercase font-black tracking-[0.3em] italic mb-1">{{ $product['category'] }}</p>
                            <h3 class="font-black text-2xl italic leading-tight text-dark uppercase tracking-tighter">{{ $product['name'] }}</h3>
                            <p class="text-primary font-black text-xl italic tracking-tighter">Rp {{ number_format($product['price'], 0, ',', '.') }}</p>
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
                        <h3 class="text-2xl font-black italic text-dark uppercase tracking-tighter">Produk Tidak Ditemukan</h3>
                        <p class="text-slate-400 font-bold italic tracking-tight">Coba kriterian filter lain untuk menemukan keunggulan Anda.</p>
                    </div>
                    <a href="{{ route('shop.index') }}" class="bg-primary text-white px-10 py-4 rounded-full font-black text-[10px] uppercase tracking-widest italic hover:bg-dark transition-all shadow-xl shadow-primary/20">Reset Filter</a>
                </div>
                @endif

                <!-- PAGINATION MOCK -->
                @if(count($products) > 0)
                <div class="flex justify-center gap-4 pt-20">
                    <button class="w-12 h-12 rounded-2xl bg-white border border-slate-100 flex items-center justify-center text-dark font-black italic hover:border-primary hover:text-primary transition-all">1</button>
                    <button class="w-12 h-12 rounded-2xl bg-slate-50 border border-transparent flex items-center justify-center text-slate-400 font-black italic hover:bg-white hover:border-slate-100 transition-all">2</button>
                    <button class="w-12 h-12 rounded-2xl bg-slate-50 border border-transparent flex items-center justify-center text-slate-400 font-black italic hover:bg-white hover:border-slate-100 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- PROMO SECTION -->
    <div class="bg-slate-50 py-32 mt-20">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            <div class="relative rounded-[4rem] overflow-hidden bg-primary p-12 md:p-24 flex flex-col md:flex-row items-center gap-12 group">
                <div class="flex-1 space-y-6 relative z-10">
                    <h2 class="text-4xl md:text-7xl font-black uppercase text-white italic leading-none tracking-tighter">GABUNG <br> KOMUNITAS ELITE</h2>
                    <p class="text-white/80 font-bold text-lg italic max-w-md leading-relaxed">Dapatkan diskon eksklusif 15% untuk pembelian pertama Anda dan akses ke rilis terbatas.</p>
                    <button class="bg-dark text-white px-12 py-5 rounded-full font-black text-xs uppercase tracking-[0.2em] hover:scale-105 transition-all shadow-2xl">Mulai Sekarang</button>
                </div>
                <div class="relative w-full md:w-1/2 flex justify-center">
                    <img src="/images/boots/adidas_f50.png" class="w-[400px] transform rotate-12 group-hover:rotate-6 transition-transform duration-1000 md:opacity-100" alt="Promo">
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .premium-shadow {
        box-shadow: 0 30px 60px -20px rgba(0, 0, 0, 0.05);
    }
    .premium-shadow:hover {
        box-shadow: 0 40px 80px -20px rgba(0, 119, 255, 0.15);
    }
    select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23000000'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-size: 1.5em;
        background-position: right 1.5em center;
        background-repeat: no-repeat;
    }
</style>
@endsection
