@extends('user.layouts.user')

@section('title', 'Dasbor Pengguna - FootballShop')

@section('content')
<div class="max-w-7xl mx-auto px-6 md:px-12 py-20">
    <!-- DASHBOARD HEADER -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-10 mb-20">
        <div class="space-y-3">
            <p class="text-primary text-xs font-black uppercase tracking-widest italic leading-none">Profil Personel</p>
            <h1 class="text-4xl md:text-6xl font-black tracking-tighter italic uppercase leading-none text-dark">Selamat Datang, <br> {{ auth()->user()->name ?? 'Pemain Pro' }}</h1>
            <p class="text-slate-400 text-sm italic font-bold tracking-tight">Mengakses analitik perlengkapan lapangan dan status pesanan secara real-time.</p>
        </div>
        <div class="flex gap-6">
            <a href="#" class="bg-white border border-slate-100 hover:border-primary/50 px-8 py-4 rounded-[2rem] text-[10px] font-black uppercase tracking-widest italic transition-all premium-shadow">Ubah Identitas</a>
            <form action="/logout" method="POST">
                @csrf
                <button class="bg-red-500/5 border border-red-500/10 text-red-600 px-8 py-4 rounded-[2rem] text-[10px] font-black uppercase tracking-widest italic hover:bg-red-600 hover:text-white transition-all shadow-xl shadow-red-500/10">Akhiri Sesi</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- STATS COLUMN -->
        <div class="lg:col-span-2 space-y-12">
            <!-- SUMMARY GRID -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-[2.5rem] space-y-6 premium-shadow border border-black/5 hover:-translate-y-1 transition-all">
                    <div class="flex items-center justify-between">
                        <span class="p-4 bg-primary/5 rounded-2xl text-primary">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        </span>
                        <span class="text-4xl font-black text-dark/20 italic tracking-tighter">08</span>
                    </div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] italic">Daftar Keinginan</p>
                </div>

                <div class="bg-white p-8 rounded-[2.5rem] space-y-6 premium-shadow border-2 border-primary/10 hover:-translate-y-1 transition-all">
                    <div class="flex items-center justify-between">
                        <span class="p-4 bg-primary text-white rounded-2xl">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 012-2h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5z"></path></svg>
                        </span>
                        <span class="text-4xl font-black text-primary/30 italic tracking-tighter">02</span>
                    </div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] italic">Kupon Aktif</p>
                </div>

                <div class="bg-white p-8 rounded-[2.5rem] space-y-6 premium-shadow border border-black/5 hover:-translate-y-1 transition-all">
                    <div class="flex items-center justify-between">
                        <span class="p-4 bg-primary/5 rounded-2xl text-primary">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        </span>
                        <span class="text-4xl font-black text-dark/20 italic tracking-tighter">12</span>
                    </div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] italic">Total Pesanan</p>
                </div>
            </div>

            <!-- RECENT ORDERS -->
            <div class="bg-white rounded-[3rem] p-10 premium-shadow border border-black/5">
                <div class="flex items-center justify-between mb-12">
                    <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark underline decoration-primary decoration-4 underline-offset-8">Pengiriman Aktif</h2>
                    <a href="/orders" class="text-[10px] font-black text-primary hover:underline uppercase tracking-widest italic">Lihat Log Transaksi</a>
                </div>

                <div class="space-y-6">
                    <div class="flex items-center justify-between p-6 bg-slate-50 border border-slate-100 rounded-3xl hover:border-primary/20 transition-all group">
                        <div class="flex items-center gap-6">
                            <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-primary premium-shadow group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-black italic text-dark leading-none">Pesanan #10476</h3>
                                <p class="text-xs text-slate-400 font-bold italic mt-1 uppercase tracking-tight">Nike Air Zoom Mercurial • Dalam perjalanan ke lapangan</p>
                            </div>
                        </div>
                        <span class="px-5 py-2 bg-primary text-white text-[10px] font-black rounded-full uppercase tracking-widest italic">Dikirim</span>
                    </div>

                    <div class="flex items-center justify-between p-6 bg-slate-50 border border-slate-100 rounded-3xl group">
                        <div class="flex items-center gap-6">
                            <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-slate-300 premium-shadow group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-black italic text-dark leading-none">Pesanan #10422</h3>
                                <p class="text-xs text-slate-400 font-bold italic mt-1 uppercase tracking-tight">Adidas F50 Elite • Selesai 28 Mar</p>
                            </div>
                        </div>
                        <span class="px-5 py-2 bg-slate-200 text-slate-400 text-[10px] font-black rounded-full uppercase tracking-widest italic">Selesai</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- SIDEBAR INFO -->
        <div class="space-y-12">
            <!-- RECENT ACTIVITY -->
            <div class="bg-white rounded-[3rem] p-10 premium-shadow border border-black/5">
                <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark mb-10">Intelijen Real-Time</h2>
                <div class="space-y-8">
                    <div class="relative pl-8 border-l-2 border-primary/20 space-y-2">
                        <div class="absolute -left-[5px] top-1.5 w-2 h-2 rounded-full bg-primary ring-4 ring-primary/10"></div>
                        <p class="text-sm font-black italic text-dark leading-none">Menambahkan Adidas F50 ke Wishlist</p>
                        <p class="text-[10px] text-slate-400 font-bold italic uppercase tracking-widest">2 Jam yang lalu</p>
                    </div>
                    <div class="relative pl-8 border-l-2 border-primary/20 space-y-2">
                        <div class="absolute -left-[5px] top-1.5 w-2 h-2 rounded-full bg-primary ring-4 ring-primary/10"></div>
                        <p class="text-sm font-black italic text-dark leading-none">Kunci Promo Baru Terdeteksi</p>
                        <p class="text-[10px] text-slate-400 font-bold italic uppercase tracking-widest">Kemarin</p>
                    </div>
                    <div class="relative pl-8 border-l-2 border-primary/20 space-y-2 opacity-40">
                        <div class="absolute -left-[5px] top-1.5 w-2 h-2 rounded-full bg-slate-300"></div>
                        <p class="text-sm font-black italic text-dark leading-none">Pesanan #10422 Dikonfirmasi</p>
                        <p class="text-[10px] text-slate-400 font-bold italic uppercase tracking-widest">3 Hari yang lalu</p>
                    </div>
                </div>
            </div>

            <!-- CUSTOMER STATUS -->
            <div class="bg-primary rounded-[3rem] p-10 premium-shadow relative overflow-hidden group">
                <div class="relative z-10 space-y-6">
                    <div class="space-y-1">
                        <p class="text-white/60 text-[10px] font-black uppercase tracking-[0.3em] italic">Peringkat Personel</p>
                        <h2 class="text-3xl font-black italic uppercase tracking-tighter text-white">Anggota Elite</h2>
                    </div>
                    <p class="text-xs text-white/80 font-bold leading-relaxed italic border-l-2 border-white/20 pl-4">Diakui sebagai profesional lapangan. Akses eksklusif ke koleksi perlengkapan Tier-1 saat ini aktif.</p>
                    <div class="space-y-2">
                        <div class="w-full bg-white/10 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-white h-full rounded-full w-3/4 group-hover:w-[85%] transition-all duration-1000"></div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-[10px] text-white/60 font-black italic">PRO XP: 7,500</span>
                            <span class="text-[10px] text-white font-black uppercase tracking-[0.2em] italic">Lv. 12 Master</span>
                        </div>
                    </div>
                </div>
                <!-- Abstract shape -->
                <div class="absolute -right-12 -bottom-12 opacity-10 pointer-events-none group-hover:scale-110 transition-transform duration-1000">
                    <svg class="w-48 h-48 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"></path></svg>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection