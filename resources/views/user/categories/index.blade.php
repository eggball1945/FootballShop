@extends('user.layouts.user')

@section('title', 'Kategori Perlengkapan - FootballShop')

@section('content')
<div class="max-w-7xl mx-auto px-6 md:px-12 py-20">
    <div class="mb-20 text-center space-y-4">
        <span class="inline-block px-5 py-2 rounded-full bg-primary/10 text-primary font-black text-[10px] uppercase tracking-[0.3em] italic">Eksplorasi Koleksi</span>
        <h1 class="text-5xl md:text-7xl font-black italic uppercase tracking-tighter text-dark leading-none">Pilih <span class="text-primary">Kategori</span> Anda</h1>
        <p class="text-slate-400 font-bold italic tracking-tight">Temukan perlengkapan yang tepat berdasarkan merek favorit atau ukuran presisi Anda.</p>
    </div>

    <!-- BRANDS SECTION -->
    <div class="mb-32">
        <div class="flex items-center gap-6 mb-12">
            <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark shrink-0">Merek Elite</h2>
            <div class="h-[2px] bg-slate-100 w-full rounded-full"></div>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8">
            @foreach($brands as $brand)
            <a href="{{ route('categories.show', ['type' => 'merek', 'slug' => $brand['slug']]) }}" class="group relative aspect-square rounded-[2rem] overflow-hidden bg-slate-50 border border-black/5 premium-shadow hover:-translate-y-2 transition-all duration-500">
                <img src="{{ asset($brand['image']) }}" alt="{{ $brand['name'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-all duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-dark/80 via-transparent to-transparent flex items-end p-8">
                    <span class="text-white font-black italic uppercase text-lg tracking-tighter transform group-hover:translate-x-2 transition-transform">{{ $brand['name'] }}</span>
                </div>
                <div class="absolute top-6 right-6 w-10 h-10 bg-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </div>
            </a>
            @endforeach
        </div>
    </div>

    <!-- SIZES SECTION -->
    <div>
        <div class="flex items-center gap-6 mb-12">
            <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark shrink-0">Ukuran Presisi</h2>
            <div class="h-[2px] bg-slate-100 w-full rounded-full"></div>
        </div>
        
        <div class="flex flex-wrap gap-6 justify-center">
            @foreach($sizes as $size)
            <a href="{{ route('categories.show', ['type' => 'ukuran', 'slug' => $size]) }}" class="group w-24 h-24 md:w-32 md:h-32 bg-white border-2 border-slate-100 rounded-[2rem] flex flex-col items-center justify-center premium-shadow hover:border-primary hover:-translate-y-2 transition-all duration-500">
                <span class="text-3xl md:text-4xl font-black italic text-dark group-hover:text-primary transition-colors tracking-tighter">{{ $size }}</span>
                <span class="text-[8px] font-black uppercase tracking-[0.2em] text-slate-400 group-hover:text-primary/60 italic mt-1">EUR SIZE</span>
            </a>
            @endforeach
        </div>
    </div>
</div>

<style>
    .premium-shadow {
        box-shadow: 0 20px 50px -20px rgba(0, 0, 0, 0.1);
    }
    .premium-shadow:hover {
        box-shadow: 0 30px 60px -20px rgba(0, 119, 255, 0.15);
    }
</style>
@endsection
