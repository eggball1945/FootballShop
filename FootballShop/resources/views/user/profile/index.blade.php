@extends('user.layouts.user')

@section('title', 'Profil Saya - FootballShop')

@section('content')
<div class="bg-white min-h-screen py-20 px-6 md:px-12">
    <div class="max-w-5xl mx-auto">

        {{-- Header --}}
        <div class="mb-16 space-y-4">
            <nav class="flex items-center gap-4 text-[10px] font-black uppercase tracking-[0.3em] italic text-slate-400">
                <a href="/" class="hover:text-primary transition-colors">BERANDA</a>
                <span class="w-1 h-1 bg-slate-200 rounded-full"></span>
                <span class="text-primary">PROFIL</span>
            </nav>
            <h1 class="text-5xl md:text-7xl font-black italic uppercase tracking-tighter text-dark leading-none">PROFIL <span class="text-primary">SAYA</span></h1>
            <p class="text-slate-400 text-sm italic font-bold tracking-tight">Kelola informasi akun dan alamat pengiriman Anda.</p>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="mb-10 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-5 rounded-2xl font-bold italic text-sm flex items-center gap-4">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Messages --}}
        @if($errors->any())
            <div class="mb-10 bg-red-50 border-l-4 border-red-500 text-red-700 p-5 rounded-2xl font-bold italic text-sm">
                <ul class="space-y-1">
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

            {{-- LEFT: Avatar & Quick Info --}}
            <div class="space-y-8">
                <div class="bg-gradient-to-br from-primary to-blue-700 rounded-[3rem] p-10 text-center text-white premium-shadow space-y-6">
                    <div class="w-28 h-28 bg-white/20 rounded-full flex items-center justify-center mx-auto border-4 border-white/30">
                        <span class="text-5xl font-black italic">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-black italic uppercase tracking-tight">{{ $user->name }}</h3>
                        <p class="text-white/70 text-xs font-bold italic mt-1">{{ $user->email }}</p>
                    </div>
                    <div class="bg-white/10 rounded-2xl p-4 space-y-2">
                        <p class="text-[9px] font-black uppercase tracking-widest text-white/60">Member Sejak</p>
                        <p class="text-sm font-black italic">{{ $user->created_at->format('d M Y') }}</p>
                    </div>
                </div>

                {{-- Quick Stats --}}
                <div class="bg-slate-50 rounded-[2.5rem] p-8 border border-slate-100 space-y-6">
                    <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Informasi Cepat</h3>
                    <div class="space-y-4">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-primary/10 text-primary rounded-xl flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <p class="text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Telepon</p>
                                <p class="text-sm font-bold text-dark">{{ $user->phone ?? 'Belum diisi' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-primary/10 text-primary rounded-xl flex items-center justify-center shrink-0 mt-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Alamat</p>
                                <p class="text-sm font-bold text-dark leading-relaxed">{{ $user->address ?? 'Belum diisi' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Forms --}}
            <div class="lg:col-span-2 space-y-10">

                {{-- Profile Form --}}
                <div class="bg-white rounded-[3rem] p-10 md:p-12 border border-slate-100 premium-shadow space-y-10">
                    <div class="flex items-center gap-6">
                        <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark shrink-0">Informasi Profil</h2>
                        <div class="h-[2px] bg-slate-100 w-full rounded-full"></div>
                    </div>

                    <form action="{{ route('user.profile.update') }}" method="POST" class="space-y-8" id="form-profile">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Name --}}
                            <div class="space-y-3">
                                <label class="text-[10px] font-black uppercase tracking-widest italic text-slate-400 ml-4">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required id="input-name"
                                       class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all placeholder:text-slate-300"
                                       placeholder="Nama lengkap anda">
                            </div>

                            {{-- Email --}}
                            <div class="space-y-3">
                                <label class="text-[10px] font-black uppercase tracking-widest italic text-slate-400 ml-4">Email</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required id="input-email"
                                       class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all placeholder:text-slate-300"
                                       placeholder="email@contoh.com">
                            </div>

                            {{-- Phone --}}
                            <div class="space-y-3">
                                <label class="text-[10px] font-black uppercase tracking-widest italic text-slate-400 ml-4">No. Telepon</label>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" id="input-phone"
                                       class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all placeholder:text-slate-300"
                                       placeholder="+62 812 3456 7890">
                            </div>

                            {{-- Address --}}
                            <div class="md:col-span-2 space-y-3">
                                <label class="text-[10px] font-black uppercase tracking-widest italic text-slate-400 ml-4">Alamat Lengkap</label>
                                <textarea rows="3" name="address" id="input-address"
                                          class="w-full bg-slate-50 border-2 border-slate-100 rounded-3xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all placeholder:text-slate-300 resize-none"
                                          placeholder="Jl. Merdeka No. 99, Jakarta Selatan, DKI Jakarta 12345">{{ old('address', $user->address) }}</textarea>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <button type="submit" id="btn-save-profile"
                                    class="bg-primary text-white px-10 py-4 rounded-2xl font-black text-[11px] uppercase tracking-widest hover:bg-dark hover:scale-105 transition-all shadow-lg shadow-primary/20 flex items-center gap-3">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Password Form --}}
                <div class="bg-white rounded-[3rem] p-10 md:p-12 border border-slate-100 premium-shadow space-y-10">
                    <div class="flex items-center gap-6">
                        <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark shrink-0">Ubah Password</h2>
                        <div class="h-[2px] bg-slate-100 w-full rounded-full"></div>
                    </div>

                    <form action="{{ route('user.profile.updatePassword') }}" method="POST" class="space-y-8" id="form-password">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Current Password --}}
                            <div class="md:col-span-2 space-y-3">
                                <label class="text-[10px] font-black uppercase tracking-widest italic text-slate-400 ml-4">Password Lama</label>
                                <input type="password" name="current_password" required id="input-current-password"
                                       class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all placeholder:text-slate-300"
                                       placeholder="Masukkan password saat ini">
                            </div>

                            {{-- New Password --}}
                            <div class="space-y-3">
                                <label class="text-[10px] font-black uppercase tracking-widest italic text-slate-400 ml-4">Password Baru</label>
                                <input type="password" name="new_password" required id="input-new-password"
                                       class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all placeholder:text-slate-300"
                                       placeholder="Minimal 8 karakter">
                            </div>

                            {{-- Confirm New Password --}}
                            <div class="space-y-3">
                                <label class="text-[10px] font-black uppercase tracking-widest italic text-slate-400 ml-4">Konfirmasi Password Baru</label>
                                <input type="password" name="new_password_confirmation" required id="input-confirm-password"
                                       class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all placeholder:text-slate-300"
                                       placeholder="Ulangi password baru">
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <button type="submit" id="btn-save-password"
                                    class="bg-slate-800 text-white px-10 py-4 rounded-2xl font-black text-[11px] uppercase tracking-widest hover:bg-dark hover:scale-105 transition-all shadow-lg shadow-dark/20 flex items-center gap-3">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                Ubah Password
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .premium-shadow {
        box-shadow: 0 40px 80px -30px rgba(0, 0, 0, 0.08);
    }
</style>
@endsection
