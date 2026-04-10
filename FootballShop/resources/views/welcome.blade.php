@extends('user.layouts.user')

@section('title', 'FootballShop - Pusat Perlengkapan Premium')

@section('content')
<!-- HERO SECTION -->
<div class="relative h-[85vh] flex items-center overflow-hidden bg-slate-900">
    <img src="/images/hero.png" alt="Football Shop" class="absolute inset-0 w-full h-full object-cover opacity-60">
    <div class="absolute inset-0 bg-gradient-to-r from-slate-900 via-slate-900/40 to-transparent"></div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-6 md:px-12 space-y-8">
        <span data-aos="fade-right" class="inline-block px-5 py-2 rounded-full bg-primary text-white font-black text-[10px] uppercase tracking-[0.3em] mb-4">
            PERLENGKAPAN ELITE
        </span>
        <h1 data-aos="fade-up" data-aos-delay="200" class="text-6xl md:text-9xl font-black leading-none tracking-tighter text-white">
            KUASAI <br> <span class="text-primary italic">PERMAINAN</span>
        </h1>
        <p class="max-w-xl text-slate-200 text-lg md:text-xl font-medium leading-relaxed italic border-l-2 border-primary pl-6">
            Kecepatan tingkat pro. Kontrol luar biasa. Evolusi performa lapangan berikutnya telah tiba.
        </p>
        <div class="flex flex-wrap gap-6 pt-6">
            <a href="{{ route('categories.index') }}" class="bg-primary text-white px-12 py-5 rounded-full font-black text-xs uppercase tracking-widest hover:bg-white hover:text-primary transition-all shadow-xl shadow-primary/20">
                LIHAT KATEGORI
            </a>
            <a href="{{ route('shop.index') }}" class="glass border border-white/20 hover:border-white/60 px-12 py-5 rounded-full font-black text-xs uppercase tracking-widest transition-all text-white">
                MULAI BELANJA
            </a>
        </div>
    </div>
</div>

<!-- FEATURED PRODUCTS -->
<div class="max-w-7xl mx-auto px-6 md:px-12 py-32 bg-white relative">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-20 gap-6">
        <div class="space-y-3" data-aos="fade-right">
            <p class="text-primary text-xs font-black uppercase tracking-widest italic">Pilihan Terbaik</p>
            <h2 class="text-4xl md:text-5xl font-black uppercase tracking-tighter leading-none italic">Produk <br> Unggulan</h2>
        </div>
        <a href="#" class="text-primary text-xs font-black uppercase border-b-2 border-primary/20 hover:border-primary pb-2 transition-all italic tracking-widest">Lihat Semua Produk</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
        <!-- Featured Products -->
        @foreach([
            ['Sepatu', 'Nike Air Zoom Mercurial', '/images/boots/nike_mercurial.png', 'Rp 4.299.000'],
            ['Sepatu', 'Adidas F50 Elite', '/images/boots/adidas_f50.png', 'Rp 3.899.000'],
            ['Sepatu', 'Puma Future Ultimate', '/images/boots/puma_future.png', 'Rp 3.299.000'],
        ] as $product)
        <div class="group space-y-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 150 }}">
            <div class="relative aspect-[3/4] rounded-[2.5rem] overflow-hidden bg-slate-50 border border-black/5 premium-shadow hover:-translate-y-2 transition-all duration-700">
                <img src="{{ $product[2] }}" alt="{{ $product[1] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                <div class="absolute inset-0 bg-primary/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center backdrop-blur-[2px]">
                    <button class="bg-dark text-white px-8 py-3 rounded-full font-black text-[10px] uppercase tracking-widest transform translate-y-8 group-hover:translate-y-0 transition-transform duration-500">Tambah Cepat</button>
                </div>
            </div>
            <div class="space-y-2 px-2 text-center">
                <p class="text-[10px] text-slate-400 uppercase font-black tracking-[0.2em] italic">{{ $product[0] }}</p>
                <h3 class="font-black text-xl italic leading-none text-dark">{{ $product[1] }}</h3>
                <p class="text-primary font-black text-lg italic tracking-tighter">{{ $product[3] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- NEWSLETTER BANNER -->
<div class="max-w-7xl mx-auto px-6 md:px-12 pb-40" data-aos="zoom-in-up">
    <div class="relative rounded-[3rem] overflow-hidden bg-primary h-[450px] flex items-center p-12 md:p-24 group">
        <div class="absolute inset-0 bg-primary/95 group-hover:bg-primary transition-colors"></div>
        <div class="relative z-10 space-y-8 max-w-2xl">
            <span class="text-white text-[10px] font-black uppercase tracking-[0.4em] italic mb-4">Pusat Informasi Elite</span>
            <h2 class="text-5xl md:text-7xl font-black uppercase tracking-tighter leading-none text-white italic">JADI YANG PERTAMA <br> TAHU.</h2>
            <p class="text-white/80 font-bold text-lg leading-relaxed italic max-w-md">Bergabung dengan lebih dari 10.000 pemain elite yang menerima update mingguan tentang koleksi terbaru.</p>
            <div class="flex flex-col sm:flex-row gap-4 max-w-md">
                <input type="text" placeholder="Email Member" class="bg-white px-8 py-5 rounded-full focus:outline-none focus:ring-4 focus:ring-black/10 font-black italic tracking-widest uppercase text-xs w-full">
                <button class="bg-dark text-white px-10 py-5 rounded-full font-black text-xs uppercase tracking-widest hover:scale-105 active:scale-95 transition-all text-center">DAFTAR SEKARANG</button>
            </div>
        </div>
        <img src="/images/boots/nike_mercurial.png" data-aos="fade-left" data-aos-delay="500" class="absolute -right-20 -bottom-20 w-[700px] object-cover opacity-10 transform rotate-12 transition-transform duration-1000 group-hover:rotate-6 shadow-2xl" alt="Promo">
    </div>
</div>
@endsection
