@extends('user.layouts.user')

@section('title', 'Koleksi Eksklusif - FootballShop')

@section('content')
<div class="max-w-7xl mx-auto px-6 md:px-12 py-20">
    <!-- HEADER -->
    <div class="mb-20 space-y-6">
        <nav class="flex items-center gap-4 text-[10px] font-black uppercase tracking-[0.3em] italic text-slate-400">
            <a href="/" class="hover:text-primary transition-colors">BERANDA</a>
            <span class="w-1 h-1 bg-slate-200 rounded-full"></span>
            <span class="text-primary truncate">KOLEKSI ELITE</span>
        </nav>
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-8">
            <h1 class="text-5xl md:text-8xl font-black italic uppercase tracking-tighter text-dark leading-none">THE <span class="text-primary">COLLECTION</span></h1>
            <p class="text-slate-400 font-bold italic tracking-tight uppercase text-xs max-w-xs">Edisi terbatas rancangan maestro sepak bola dunia. Tersedia eksklusif untuk level profesional.</p>
        </div>
    </div>

    <!-- COLLECTIONS GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
        @foreach($collections as $col)
        <a href="{{ route('collections.show', $col['slug']) }}" class="group block relative overflow-hidden rounded-[3rem] aspect-[4/5] bg-dark premium-shadow">
            <img src="{{ $col['image'] }}" alt="{{ $col['name'] }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 opacity-70 group-hover:opacity-100 transition-all duration-1000">
            <div class="absolute inset-0 bg-gradient-to-t from-dark via-dark/40 to-transparent opacity-90 group-hover:opacity-100 transition-opacity"></div>
            
            <div class="absolute inset-0 p-10 flex flex-col justify-end">
                <div class="space-y-4 transform translate-y-8 group-hover:translate-y-0 transition-transform duration-500">
                    <span class="inline-block px-4 py-2 bg-primary text-white text-[8px] font-black uppercase tracking-[0.3em] italic rounded-full shadow-lg shadow-primary/20">Series</span>
                    <h3 class="text-4xl font-black text-white italic uppercase tracking-tighter leading-none">{{ $col['name'] }}</h3>
                    <p class="text-slate-300 text-xs font-bold italic line-clamp-2 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">{{ $col['desc'] }}</p>
                    
                    <div class="pt-4 flex items-center gap-4 text-primary opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">
                        <span class="text-[10px] font-black uppercase tracking-widest italic">Eksplorasi</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </div>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>

<style>
    .premium-shadow {
        box-shadow: 0 30px 60px -20px rgba(0, 0, 0, 0.2);
    }
    .premium-shadow:hover {
        box-shadow: 0 40px 80px -20px rgba(0, 119, 255, 0.3);
    }
</style>
@endsection
