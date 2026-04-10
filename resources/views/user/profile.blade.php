@extends('user.layouts.user')

@section('title', 'Profil Saya - FootballShop')

@section('content')
<div class="max-w-7xl mx-auto px-6 md:px-12 py-20">
    <!-- PROFILE HEADER -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-10 mb-20" data-aos="fade-down">
        <div class="space-y-3">
            <p class="text-primary text-xs font-black uppercase tracking-widest italic leading-none">Manajemen Akun</p>
            <h1 class="text-4xl md:text-6xl font-black tracking-tighter italic uppercase leading-none text-dark">Profil <br> Personel</h1>
            <p class="text-slate-400 text-sm italic font-bold tracking-tight">Perbarui identitas dan keamanan akun Anda untuk performa maksimal.</p>
        </div>
        <div class="hidden md:block">
            <div class="w-32 h-32 bg-primary/5 rounded-[2.5rem] flex items-center justify-center text-primary premium-shadow border border-primary/10">
                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-10 p-6 bg-emerald-50 border border-emerald-100 rounded-[2rem] text-emerald-600 text-xs font-black uppercase tracking-widest italic animate-pulse">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- FORM COLUMN -->
        <div class="lg:col-span-2 space-y-12">
            <div class="bg-white rounded-[3rem] p-10 premium-shadow border border-black/5" data-aos="fade-up">
                <div class="flex items-center gap-4 mb-12">
                    <div class="w-1.5 h-8 bg-primary rounded-full"></div>
                    <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark">Informasi Dasar</h2>
                </div>

                <form action="{{ route('user.profile.update') }}" method="POST" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-3">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic ml-4">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                                class="w-full bg-slate-50 border border-slate-100 rounded-[1.5rem] px-6 py-4 text-sm font-bold italic focus:outline-none focus:ring-4 focus:ring-primary/10 transition-all @error('name') border-red-500 @enderror">
                            @error('name') <p class="text-red-500 text-[10px] font-bold italic ml-4">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-3">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic ml-4">Alamat Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                                class="w-full bg-slate-50 border border-slate-100 rounded-[1.5rem] px-6 py-4 text-sm font-bold italic focus:outline-none focus:ring-4 focus:ring-primary/10 transition-all @error('email') border-red-500 @enderror">
                            @error('email') <p class="text-red-500 text-[10px] font-bold italic ml-4">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-3">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic ml-4">Nomor Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" 
                                class="w-full bg-slate-50 border border-slate-100 rounded-[1.5rem] px-6 py-4 text-sm font-bold italic focus:outline-none focus:ring-4 focus:ring-primary/10 transition-all @error('phone') border-red-500 @enderror">
                            @error('phone') <p class="text-red-500 text-[10px] font-bold italic ml-4">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2 space-y-3">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic ml-4">Alamat Lengkap</label>
                            <textarea name="address" rows="3" 
                                class="w-full bg-slate-50 border border-slate-100 rounded-[1.5rem] px-6 py-4 text-sm font-bold italic focus:outline-none focus:ring-4 focus:ring-primary/10 transition-all @error('address') border-red-500 @enderror">{{ old('address', $user->address) }}</textarea>
                            @error('address') <p class="text-red-500 text-[10px] font-bold italic ml-4">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="pt-8 border-t border-slate-100">
                        <div class="flex items-center gap-4 mb-12">
                            <div class="w-1.5 h-8 bg-primary rounded-full"></div>
                            <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark">Keamanan Akun</h2>
                        </div>

                        <div class="space-y-8">
                            <div class="space-y-3">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic ml-4">Password Saat Ini (Hanya jika ingin mengubah password)</label>
                                <input type="password" name="current_password" 
                                    class="w-full bg-slate-50 border border-slate-100 rounded-[1.5rem] px-6 py-4 text-sm font-bold italic focus:outline-none focus:ring-4 focus:ring-primary/10 transition-all @error('current_password') border-red-500 @enderror">
                                @error('current_password') <p class="text-red-500 text-[10px] font-bold italic ml-4">{{ $message }}</p> @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-3">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic ml-4">Password Baru</label>
                                    <input type="password" name="new_password" 
                                        class="w-full bg-slate-50 border border-slate-100 rounded-[1.5rem] px-6 py-4 text-sm font-bold italic focus:outline-none focus:ring-4 focus:ring-primary/10 transition-all @error('new_password') border-red-500 @enderror">
                                    @error('new_password') <p class="text-red-500 text-[10px] font-bold italic ml-4">{{ $message }}</p> @enderror
                                </div>

                                <div class="space-y-3">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic ml-4">Konfirmasi Password</label>
                                    <input type="password" name="new_password_confirmation" 
                                        class="w-full bg-slate-50 border border-slate-100 rounded-[1.5rem] px-6 py-4 text-sm font-bold italic focus:outline-none focus:ring-4 focus:ring-primary/10 transition-all">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-10">
                        <button type="submit" class="w-full md:w-auto bg-primary text-white px-12 py-5 rounded-[2rem] text-xs font-black uppercase tracking-[0.2em] italic hover:bg-dark transition-all shadow-xl shadow-primary/20 flex items-center justify-center gap-3 group">
                            Simpan Perubahan
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="space-y-12">
            <!-- STATUS CARD -->
            <div class="bg-dark rounded-[3rem] p-10 premium-shadow relative overflow-hidden group" data-aos="fade-left">
                <div class="relative z-10 space-y-6">
                    <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-white italic font-black">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-xl font-black italic uppercase tracking-tighter text-white">{{ $user->name }}</h3>
                        <p class="text-[10px] text-white/40 font-black uppercase tracking-widest italic">Member Sejak {{ $user->created_at->format('M Y') }}</p>
                    </div>
                    <div class="pt-6 border-t border-white/10">
                        <p class="text-xs text-white/60 font-bold leading-relaxed italic">Status akun Anda saat ini adalah <span class="text-primary uppercase">Aktif</span>. Anda memiliki akses penuh ke fitur elite FootballShop.</p>
                    </div>
                </div>
                <!-- Abstract BG -->
                <div class="absolute -right-10 -bottom-10 opacity-5 pointer-events-none group-hover:scale-110 transition-transform duration-1000">
                    <svg class="w-48 h-48 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"></path></svg>
                </div>
            </div>

            <!-- QUICK LINKS -->
            <div class="bg-white rounded-[3rem] p-10 premium-shadow border border-black/5" data-aos="fade-left" data-aos-delay="100">
                <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark mb-10">Navigasi Cepat</h2>
                <div class="space-y-4">
                    <a href="{{ route('user.dashboard') }}" class="flex items-center justify-between p-5 bg-slate-50 border border-slate-100 rounded-2xl hover:border-primary/20 hover:bg-white transition-all group">
                        <span class="text-xs font-black uppercase tracking-widest italic text-slate-400 group-hover:text-dark">Dasbor</span>
                        <svg class="w-4 h-4 text-slate-300 group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </a>
                    <a href="{{ route('user.orders') }}" class="flex items-center justify-between p-5 bg-slate-50 border border-slate-100 rounded-2xl hover:border-primary/20 hover:bg-white transition-all group">
                        <span class="text-xs font-black uppercase tracking-widest italic text-slate-400 group-hover:text-dark">Pesanan Saya</span>
                        <svg class="w-4 h-4 text-slate-300 group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
