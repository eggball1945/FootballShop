<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FootballShop - Perlengkapan Sepak Bola Elite')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0077ff',
                        secondary: '#f4f7fa',
                        dark: '#1e293b',
                    },
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    
    <style>
        [x-cloak] { display: none !important; }
        
        .premium-shadow {
            box-shadow: 0 10px 40px -10px rgba(0, 0, 0, 0.08);
        }
        
        .navbar-glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body class="bg-white text-dark font-sans antialiased">

    <!-- NAVBAR -->
    <nav x-data="{ mobileMenuOpen: false, scrolled: false }" 
         @scroll.window="scrolled = (window.pageYOffset > 20)"
         :class="{ 'py-3 bg-primary/95 backdrop-blur-md shadow-xl': scrolled, 'py-5 bg-primary': !scrolled }"
         class="sticky top-0 w-full z-50 px-6 md:px-12 flex items-center justify-between transition-all duration-300">
        
        <!-- Logo -->
        <a href="/" class="flex items-center gap-3 group">
            <div class="w-10 h-10 bg-white text-primary rounded-xl flex items-center justify-center font-black italic text-xl shadow-lg transition-transform group-hover:scale-105">F</div>
            <span class="text-2xl font-black tracking-tighter text-white italic">
                FOOTBALL<span class="opacity-80">SHOP</span>
            </span>
        </a>
        
        <!-- Desktop Menu -->
        <div class="hidden lg:flex items-center p-1.5 bg-white/10 backdrop-blur-md rounded-full border border-white/20">
            <a href="/" class="px-6 py-2 rounded-full text-xs font-black uppercase tracking-widest italic {{ request()->is('/') ? 'bg-white text-primary shadow-sm' : 'text-white/80 hover:text-white hover:bg-white/10' }} transition-all">Beranda</a>
            <!-- <a href="{{ route('categories.index') }}" class="px-6 py-2 rounded-full text-xs font-black uppercase tracking-widest italic {{ request()->routeIs('categories.*') ? 'bg-white text-primary shadow-sm' : 'text-white/80 hover:text-white hover:bg-white/10' }} transition-all">Kategori</a> -->
            <a href="{{ route('shop.index') }}" class="px-6 py-2 rounded-full text-xs font-black uppercase tracking-widest italic {{ request()->routeIs('shop.index') ? 'bg-white text-primary shadow-sm' : 'text-white/80 hover:text-white hover:bg-white/10' }} transition-all">Toko</a>
            
            @auth
                <div class="w-px h-4 bg-white/30 mx-2"></div>
                <a href="{{ route('user.dashboard') }}" class="px-6 py-2 rounded-full text-xs font-black uppercase tracking-widest italic {{ request()->is('dashboard') ? 'bg-white text-primary shadow-sm' : 'text-white/80 hover:text-white hover:bg-white/10' }} transition-all">Dasbor</a>
                <a href="{{ route('user.orders') }}" class="px-6 py-2 rounded-full text-xs font-black uppercase tracking-widest italic {{ request()->is('orders') ? 'bg-white text-primary shadow-sm' : 'text-white/80 hover:text-white hover:bg-white/10' }} transition-all">Pesanan</a>
                <a href="{{ route('user.profile') }}" class="px-6 py-2 rounded-full text-xs font-black uppercase tracking-widest italic {{ request()->is('profile') ? 'bg-white text-primary shadow-sm' : 'text-white/80 hover:text-white hover:bg-white/10' }} transition-all">Profil</a>
            @endauth
        </div>
        
        <!-- Actions & Mobile Toggle -->
        <div class="flex items-center gap-3">
            <button class="w-10 h-10 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-white hover:bg-white hover:text-primary transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </button>
            
            @auth
                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="w-10 h-10 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-white hover:bg-white hover:text-primary transition-all relative group">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    @php $cartCount = collect(session()->get('cart', []))->sum('quantity'); @endphp
                    @if($cartCount > 0)
                    <span class="absolute -top-1 -right-1 bg-white text-primary text-[9px] font-black w-4 h-4 flex items-center justify-center rounded-full transition-colors shadow-sm group-hover:bg-dark group-hover:text-white">{{ $cartCount }}</span>
                    @endif
                </a>
                
                <!-- User Menu Dropdown -->
                <div class="relative" x-data="{ userMenuOpen: false }" @click.away="userMenuOpen = false">
                    <button @click="userMenuOpen = !userMenuOpen" class="w-10 h-10 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-white hover:bg-white hover:text-primary transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </button>
                    
                    <div x-show="userMenuOpen" x-transition.opacity.scale.95 class="absolute right-0 mt-3 w-48 bg-white rounded-2xl premium-shadow border border-slate-100 overflow-hidden" style="display: none;">
                        <a href="{{ route('user.dashboard') }}" class="block px-5 py-3 text-xs font-black uppercase tracking-widest italic text-dark hover:bg-slate-50 hover:pl-6 transition-all">Dasbor</a>
                        <a href="{{ route('user.profile') }}" class="block px-5 py-3 text-xs font-black uppercase tracking-widest italic text-dark hover:bg-slate-50 hover:pl-6 transition-all">Profil Saya</a>
                        <form action="/logout" method="POST" class="block w-full">
                            @csrf
                            <button type="submit" class="w-full text-left px-5 py-3 text-xs font-black uppercase tracking-widest italic text-red-500 hover:bg-red-50 hover:pl-6 transition-all">Logout</button>
                        </form>
                    </div>
                </div>
            @else
                <div class="hidden sm:flex items-center gap-2">
                    <a href="/login" class="px-5 py-2.5 rounded-full text-[10px] font-black uppercase tracking-widest italic text-white/80 hover:text-white hover:bg-white/10 transition-all">Masuk</a>
                    <a href="/register" class="bg-white text-primary px-6 py-2.5 rounded-full hover:bg-dark hover:text-white transition-all duration-300 font-black text-[10px] uppercase tracking-widest shadow-lg shadow-black/10">Daftar</a>
                </div>
            @endauth

            <!-- Mobile Menu Toggle -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden w-10 h-10 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-white hover:bg-white hover:text-primary transition-all">
                <svg x-show="!mobileMenuOpen" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                <svg x-show="mobileMenuOpen" class="w-4 h-4" style="display: none;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Mobile Menu Drawer Overlay -->
        <div x-show="mobileMenuOpen" x-transition.opacity class="fixed inset-0 bg-dark/40 backdrop-blur-sm z-40 lg:hidden" style="display: none;"></div>
        
        <!-- Mobile Menu Drawer (Blue Theme too, or keep White?) Let's keep it White for contrast and readability -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full"
             class="fixed right-0 top-0 bottom-0 w-[85%] max-w-sm bg-primary z-50 flex flex-col pt-8 pb-8 px-8 lg:hidden shadow-2xl" style="display: none;">
             
            <div class="flex items-center justify-between mb-12">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-white text-primary rounded-lg flex items-center justify-center font-black italic text-sm">F</div>
                    <span class="text-lg font-black tracking-tighter text-white italic">FOOTBALL<span class="opacity-80">SHOP</span></span>
                </div>
                <button @click="mobileMenuOpen = false" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-white hover:text-red-500 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="flex-1 flex flex-col gap-6">
                <a href="/" class="text-2xl font-black uppercase tracking-tighter italic {{ request()->is('/') ? 'text-white' : 'text-white/60 hover:text-white' }} transition-colors">Beranda</a>
                <a href="{{ route('categories.index') }}" class="text-2xl font-black uppercase tracking-tighter italic {{ request()->routeIs('categories.*') ? 'text-white' : 'text-white/60 hover:text-white' }} transition-colors">Kategori</a>
                <a href="{{ route('shop.index') }}" class="text-2xl font-black uppercase tracking-tighter italic {{ request()->is('shop') ? 'text-white' : 'text-white/60 hover:text-white' }} transition-colors">Toko</a>
                
                @auth
                    <div class="w-12 h-1 bg-white/20 my-2 rounded-full"></div>
                    <a href="{{ route('user.dashboard') }}" class="text-2xl font-black uppercase tracking-tighter italic {{ request()->is('dashboard') ? 'text-white' : 'text-white/60 hover:text-white' }} transition-colors">Dasbor</a>
                    <a href="{{ route('user.orders') }}" class="text-2xl font-black uppercase tracking-tighter italic {{ request()->is('orders') ? 'text-white' : 'text-white/60 hover:text-white' }} transition-colors">Pesanan</a>
                    <a href="{{ route('user.profile') }}" class="text-2xl font-black uppercase tracking-tighter italic {{ request()->is('profile') ? 'text-white' : 'text-white/60 hover:text-white' }} transition-colors">Profil</a>
                @else
                    <div class="w-12 h-1 bg-white/20 my-2 rounded-full"></div>
                    <a href="/login" class="text-2xl font-black uppercase tracking-tighter italic text-white/60 hover:text-white hover:translate-x-2 transition-all">Masuk</a>
                    <a href="/register" class="text-2xl font-black uppercase tracking-tighter italic text-white hover:translate-x-2 transition-all drop-shadow-md">Daftar Elite</a>
                @endauth
            </div>
            
            <div class="mt-auto space-y-6 pt-8 border-t border-white/20 text-white/80">
                <div class="flex gap-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-white hover:text-primary transition-all"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg></a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-white hover:text-primary transition-all"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg></a>
                </div>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-50 mt-32 pt-20 pb-10 px-6 border-t border-black/5">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-16 mb-20">
            <div class="space-y-6">
                <h3 class="text-2xl font-bold tracking-tighter">
                    FOOTBALL<span class="text-primary">SHOP</span>
                </h3>
                <p class="text-slate-500 text-sm leading-relaxed max-w-xs uppercase font-medium italic">
                    Destinasi elite untuk pemain profesional. Tingkatkan potensi Anda dengan perlengkapan terbaik kami.
                </p>
                <div class="flex gap-4">
                    <div class="w-8 h-8 rounded-full bg-slate-200"></div>
                    <div class="w-8 h-8 rounded-full bg-slate-200"></div>
                    <div class="w-8 h-8 rounded-full bg-slate-200"></div>
                </div>
            </div>
            
            <div class="space-y-6">
                <h4 class="font-black text-xs uppercase tracking-widest text-dark">Kategori</h4>
                <ul class="text-slate-500 text-sm space-y-3 font-medium">
                    <li><a href="{{ route('categories.show', ['type' => 'Sepatu', 'slug' => 'sepatu']) }}" class="hover:text-primary transition-colors italic uppercase">Sepatu Pro</a></li>
                    <li><a href="{{ route('categories.show', ['type' => 'Kit Pro', 'slug' => 'kit-pro']) }}" class="hover:text-primary transition-colors italic uppercase">Jersey Autentik</a></li>
                    <li><a href="{{ route('categories.show', ['type' => 'Bola', 'slug' => 'bola']) }}" class="hover:text-primary transition-colors italic uppercase">Bola Match</a></li>
                    <li><a href="{{ route('categories.show', ['type' => 'Sarung Tangan', 'slug' => 'sarung-tangan']) }}" class="hover:text-primary transition-colors italic uppercase">Aksesosris</a></li>
                </ul>
            </div>
            
            <div class="space-y-6">
                <h4 class="font-black text-xs uppercase tracking-widest text-dark">Bantuan</h4>
                <ul class="text-slate-500 text-sm space-y-3 font-medium">
                    <li><a href="#" class="hover:text-primary transition-colors italic uppercase">Status Pesanan</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors italic uppercase">Panduan Ukuran</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors italic uppercase">Pusat Pengembalian</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors italic uppercase">Layanan Pelanggan</a></li>
                </ul>
            </div>
            
            <div class="space-y-6">
                <h4 class="font-black text-xs uppercase tracking-widest text-dark">Gabung Elite</h4>
                <p class="text-slate-500 text-xs font-semibold italic">Dapatkan update koleksi terbaru lebih awal.</p>
                <div class="flex">
                    <input type="text" placeholder="Alamat Email" class="bg-white border border-slate-200 px-5 py-3 text-xs rounded-l-2xl focus:outline-none focus:ring-2 focus:ring-primary/20 w-full font-bold italic">
                    <button class="bg-primary text-white px-6 py-3 font-black text-[10px] rounded-r-2xl uppercase tracking-widest hover:bg-dark transition-all">GABUNG</button>
                </div>
            </div>
        </div>
        
        <div class="max-w-7xl mx-auto pt-10 border-t border-black/5 flex flex-col md:flex-row justify-between items-center gap-6 text-[10px] text-slate-400 font-bold tracking-widest">
            <p>© 2026 FOOTBALLSHOP. PUSAT PERLENGKAPAN PREMIUM.</p>
            <div class="flex gap-10">
                <a href="#" class="hover:text-primary uppercase italic">Kebijakan Privasi</a>
                <a href="#" class="hover:text-primary uppercase italic">Ketentuan Lanyanan</a>
            </div>
        </div>
    </footer>

    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100,
        });
    </script>
</body>
</html>
