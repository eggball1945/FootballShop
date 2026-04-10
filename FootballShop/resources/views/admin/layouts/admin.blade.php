<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Elite') - FootballShop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0077ff',
                        dark: '#0B0E14',
                        slate: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                        }
                    },
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        .premium-shadow {
            box-shadow: 0 20px 50px -15px rgba(0, 0, 0, 0.05);
        }
        .navbar-glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-dark font-sans antialiased min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-80 border-r border-slate-200 p-10 hidden lg:flex flex-col justify-between bg-white sticky top-0 h-screen">
        <div class="space-y-20">
            <a href="/" class="text-3xl font-black italic tracking-tighter hover:text-primary transition-colors leading-none uppercase">
                ELITE<span class="text-primary tracking-normal uppercase">ADMIN</span>
            </a>
            
            <nav class="space-y-12">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em] ml-2 italic">Menu Utama</p>
                <div class="space-y-4">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-6 px-6 py-4 {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white shadow-2xl shadow-primary/30 transform scale-105' : 'text-slate-400 hover:text-primary' }} text-[10px] font-black uppercase tracking-widest rounded-3xl transition-all italic">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a2 2 0 002 2h3a2 2 0 002-2V7"></path></svg>
                        Ringkasan Toko
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="flex items-center gap-6 px-6 py-4 {{ request()->routeIs('admin.products.*') ? 'bg-primary text-white shadow-2xl shadow-primary/30 transform scale-105' : 'text-slate-400 hover:text-primary' }} text-[10px] font-black uppercase tracking-widest rounded-3xl transition-all italic">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        Produk & Stok
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-6 px-6 py-4 {{ request()->routeIs('admin.orders.*') ? 'bg-primary text-white shadow-2xl shadow-primary/30 transform scale-105' : 'text-slate-400 hover:text-primary' }} text-[10px] font-black uppercase tracking-widest rounded-3xl transition-all italic">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        Pesanan Masuk
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-6 px-6 py-4 {{ request()->routeIs('admin.reports.*') ? 'bg-primary text-white shadow-2xl shadow-primary/30 transform scale-105' : 'text-slate-400 hover:text-primary' }} text-[10px] font-black uppercase tracking-widest rounded-3xl transition-all italic">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        Laporan Penjualan
                    </a>
                </div>
            </nav>
        </div>

        <div class="space-y-6">
            <div class="p-6 bg-slate-50 rounded-[2rem] border border-slate-100 space-y-3">
                <p class="text-[9px] text-slate-400 font-black uppercase italic tracking-[0.2em]">Status Toko</p>
                <div class="flex items-center gap-3">
                    <div class="w-2.5 h-2.5 rounded-full bg-primary animate-pulse shadow-lg shadow-primary/50"></div>
                    <span class="text-[10px] font-black text-dark italic uppercase tracking-widest">Toko Online Aktif</span>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button class="w-full text-left px-6 py-3 text-[10px] font-black text-red-500 hover:text-red-600 transition-colors uppercase tracking-[0.2em] italic underline decoration-2 underline-offset-4">Keluar (Logout)</button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-12 md:p-20 space-y-20 overflow-y-auto">
        <!-- HEADER -->
        <header class="flex flex-col md:flex-row md:items-center justify-between gap-10">
            <div class="space-y-3">
                <p class="text-primary text-xs font-black uppercase tracking-widest italic leading-none">Sistem Berjalan Lancar</p>
                <h1 class="text-5xl font-black italic tracking-tighter uppercase leading-none text-dark">
                    @yield('header_title', 'Statistik Toko')
                </h1>
                <p class="text-slate-400 text-sm italic font-bold tracking-tight">
                    @yield('header_subtitle', 'Ringkasan performa penjualan FootballShop hari ini.')
                </p>
            </div>
            <div class="flex items-center gap-8">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-black italic uppercase tracking-tighter text-dark leading-none">Administrator</p>
                    <p class="text-[10px] text-primary font-black italic tracking-widest uppercase mt-1">Super Admin</p>
                </div>
                <div class="w-16 h-16 bg-white rounded-3xl flex items-center justify-center text-primary border-4 border-slate-50 font-black italic uppercase text-2xl premium-shadow shadow-primary/10">
                    A1
                </div>
            </div>
        </header>

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
