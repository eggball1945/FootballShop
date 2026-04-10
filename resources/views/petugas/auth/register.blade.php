<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Petugas - Elite Petugas Portal</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563eb', /* Blue for petugas */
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
        .premium-shadow {
            box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-slate-50 font-sans antialiased min-h-screen flex items-center justify-center p-6 relative overflow-hidden">

    <!-- Background Pattern -->
    <div class="absolute inset-0 pointer-events-none opacity-5">
        <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M 40 0 L 0 0 0 40" fill="none" stroke="currentColor" stroke-width="1"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#grid)" />
        </svg>
    </div>

    <!-- Login Container -->
    <div class="relative w-full max-w-5xl flex flex-col md:flex-row bg-white rounded-[3rem] premium-shadow border border-slate-100 overflow-hidden min-h-[600px]">
        
        <!-- Left Side: Branding -->
        <div class="w-full md:w-5/12 bg-dark p-12 md:p-16 flex flex-col justify-between relative overflow-hidden text-white">
            <div class="absolute inset-0 opacity-20 bg-[url('/images/hero.png')] bg-cover bg-center mix-blend-overlay"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-dark to-transparent"></div>
            
            <div class="relative z-10 flex items-center gap-3">
                <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center font-black italic text-xl shadow-lg shadow-primary/30">F</div>
                <span class="text-2xl font-black tracking-tighter italic uppercase text-white">
                    FOOTBALL<span class="text-primary">SHOP</span>
                </span>
            </div>

            <div class="relative z-10 space-y-4 mt-20">
                <span class="inline-block px-4 py-2 bg-white/10 backdrop-blur-md rounded-full text-[10px] font-black uppercase tracking-[0.3em] italic text-slate-300">Sistem Internal</span>
                <h1 class="text-4xl lg:text-5xl font-black italic uppercase tracking-tighter leading-none">
                    PENDAFTARAN <br> <span class="text-primary">PETUGAS</span>
                </h1>
                <p class="text-slate-400 text-sm italic font-bold tracking-tight">Otentikasi khusus untuk petugas operasional pengelola pesanan platform.</p>
            </div>
            
            <div class="relative z-10 mt-12 pt-8 border-t border-white/10 text-xs text-slate-500 font-bold tracking-widest uppercase italic">
                © 2026 Petugas Operations
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="w-full md:w-7/12 p-12 md:p-16 xl:p-24 flex items-center bg-white z-10">
            <div class="w-full max-w-md mx-auto space-y-8">
                
                <div class="space-y-3">
                    <h2 class="text-3xl font-black uppercase tracking-tighter italic text-dark">Daftar Petugas Baru</h2>
                    <p class="text-slate-400 text-sm font-bold italic tracking-tight">Silakan buat identitas petugas operasional Anda.</p>
                </div>

                @if($errors->any())
                    <div class="bg-red-50 border border-red-100 text-red-500 text-xs font-black uppercase tracking-widest italic p-4 rounded-2xl flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('petugas.register') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="space-y-3">
                        <label for="username" class="text-[10px] font-black uppercase tracking-widest italic text-slate-400 ml-4">Nama Petugas / Username Baru</label>
                        <div class="relative flex items-center">
                            <div class="absolute left-6 text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <input type="text" id="username" name="username" placeholder="Buat username petugas" required class="w-full bg-slate-50 border border-slate-100 rounded-2xl pl-16 pr-6 py-5 text-sm font-bold italic focus:outline-none focus:ring-4 focus:ring-primary/10 transition-all text-dark placeholder:text-slate-300">
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between ml-4 mr-2">
                            <label for="password" class="text-[10px] font-black uppercase tracking-widest italic text-slate-400">Kata Sandi Baru</label>
                        </div>
                        <div class="relative flex items-center">
                            <div class="absolute left-6 text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                            <input type="password" id="password" name="password" placeholder="••••••••" required class="w-full bg-slate-50 border border-slate-100 rounded-2xl pl-16 pr-6 py-5 text-sm font-bold focus:outline-none focus:ring-4 focus:ring-primary/10 transition-all text-dark placeholder:text-slate-300 tracking-widest">
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between ml-4 mr-2">
                            <label for="password_confirmation" class="text-[10px] font-black uppercase tracking-widest italic text-slate-400">Konfirmasi Kata Sandi</label>
                        </div>
                        <div class="relative flex items-center">
                            <div class="absolute left-6 text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required class="w-full bg-slate-50 border border-slate-100 rounded-2xl pl-16 pr-6 py-5 text-sm font-bold focus:outline-none focus:ring-4 focus:ring-primary/10 transition-all text-dark placeholder:text-slate-300 tracking-widest">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full bg-primary text-white py-5 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-dark transition-all duration-300 shadow-xl shadow-primary/20 hover:shadow-2xl hover:shadow-dark/20 hover:-translate-y-1 italic flex items-center justify-center gap-3">
                            <span>Daftar & Akses Ruang Kerja</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>

                    <div class="text-center pt-2">
                        <a href="{{ route('petugas.login') }}" class="text-[10px] font-black uppercase tracking-widest italic text-slate-400 hover:text-primary transition-colors">Sudah punya akun? Kembali ke Login</a>
                    </div>
                </form>
                
            </div>
        </div>

    </div>

</body>
</html>
