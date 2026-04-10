<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gabung Skuad - FootballShop Elite</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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
            box-shadow: 0 20px 50px -15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-slate-50 text-dark font-sans min-h-screen flex items-center justify-center p-6">

    <div class="max-w-5xl w-full grid grid-cols-1 md:grid-cols-2 rounded-[2.5rem] overflow-hidden bg-white premium-shadow border border-black/5">
        <!-- IMAGE SIDE -->
        <div class="hidden md:block relative overflow-hidden group">
            <img src="/images/hero.png" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-[2000ms]">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent mix-blend-multiply"></div>
            <div class="absolute bottom-16 left-16 right-16 space-y-6">
                <span class="inline-block px-4 py-1.5 bg-white text-primary text-[10px] font-black uppercase tracking-[0.2em] rounded-full italic">Pusat Pemain Elite</span>
                <h2 class="text-5xl font-black leading-none tracking-tighter text-white italic uppercase">
                    GABUNG KE <br> SKUAD BARU
                </h2>
                <p class="text-white/80 text-sm font-bold italic leading-relaxed max-w-xs">
                    Daftar untuk mendapatkan akses awal ke koleksi profesional dan analitik lapangan.
                </p>
            </div>
        </div>

        <!-- FORM SIDE -->
        <div class="p-16 space-y-12 flex flex-col justify-center">
            <div class="space-y-4">
                <a href="/" class="text-2xl font-black tracking-tighter text-dark hover:text-primary transition-colors italic">
                    FOOTBALL<span class="text-primary tracking-normal uppercase">SHOP</span>
                </a>
                <div class="space-y-1">
                    <h1 class="text-4xl font-black tracking-tighter leading-none italic uppercase">Portal <br> Pendaftaran</h1>
                    <p class="text-slate-400 text-sm italic font-bold tracking-tight">Jadilah anggota elite komunitas sepak bola.</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="bg-red-500/5 border-l-4 border-red-500 text-red-600 p-5 rounded-xl text-xs font-black italic tracking-widest uppercase">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="/register" class="space-y-5">
                @csrf
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] ml-2 italic">Nama Lengkap Personel</label>
                    <input type="text" name="name" required placeholder="Nama Anda" class="w-full bg-slate-50 border border-slate-100 rounded-3xl px-8 py-4 text-sm focus:outline-none focus:ring-4 focus:ring-primary/10 focus:border-primary/50 transition-all font-bold italic uppercase tracking-widest text-dark">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] ml-2 italic">Email Komunikasi</label>
                    <input type="email" name="email" required placeholder="nama@domain.pro" class="w-full bg-slate-50 border border-slate-100 rounded-3xl px-8 py-4 text-sm focus:outline-none focus:ring-4 focus:ring-primary/10 focus:border-primary/50 transition-all font-bold italic uppercase tracking-widest text-dark">
                </div>
                
                <div class="grid grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] italic">Kunci Akses</label>
                        <input type="password" name="password" required placeholder="••••••••" class="w-full bg-slate-50 border border-slate-100 rounded-3xl px-8 py-4 text-sm focus:outline-none focus:ring-4 focus:ring-primary/10 focus:border-primary/50 transition-all font-bold italic tracking-widest text-dark">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] italic">Konfirmasi Kunci</label>
                        <input type="password" name="password_confirmation" required placeholder="••••••••" class="w-full bg-slate-50 border border-slate-100 rounded-3xl px-8 py-4 text-sm focus:outline-none focus:ring-4 focus:ring-primary/10 focus:border-primary/50 transition-all font-bold italic tracking-widest text-dark">
                    </div>
                </div>

                <div class="flex items-start gap-4 px-2 pt-4">
                    <input type="checkbox" id="terms" required class="mt-1 w-5 h-5 rounded-lg border-slate-200 bg-slate-50 text-primary focus:ring-primary/20 cursor-pointer">
                    <label for="terms" class="text-[9px] text-slate-400 font-black italic uppercase tracking-widest cursor-pointer leading-relaxed">SAYA MENYETUJUI <a href="#" class="text-primary underline">ATURAN PROTOKOL</a> DAN <a href="#" class="text-primary underline">KEBIJAKAN LAPANGAN</a>.</label>
                </div>

                <button type="submit" class="w-full bg-primary text-white py-5 rounded-[2rem] font-black text-xs uppercase tracking-[0.4em] italic hover:bg-dark active:scale-[0.98] transition-all shadow-2xl shadow-primary/30 mt-6">
                    SELESAIKAN PENDAFTARAN
                </button>
            </form>

            <p class="text-center text-[10px] text-slate-400 font-black italic uppercase tracking-widest">
                SUDAH TERDAFTAR? 
                <a href="/login" class="text-primary font-black hover:underline italic">MASUK</a>
            </p>
        </div>
    </div>

</body>
</html>