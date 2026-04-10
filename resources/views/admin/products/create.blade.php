@extends('admin.layouts.admin')

@section('title', 'Tambah Produk Baru')

@section('header_title')
    Tambah <br> <span class="text-primary tracking-normal uppercase italic">Produk</span>
@endsection

@section('header_subtitle', 'Masukkan detail produk beserta stok awal.')

@section('content')
<div class="bg-white rounded-[3rem] p-12 premium-shadow max-w-4xl border border-slate-100">
    <div class="flex items-center justify-between mb-10 border-b-2 border-slate-50 pb-6">
        <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark underline decoration-primary decoration-4 underline-offset-8">Informasi Produk</h2>
        <a href="{{ route('admin.products.index') }}" class="text-[10px] font-black uppercase text-slate-400 hover:text-primary transition-colors tracking-widest italic flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-xl mb-8 italic font-bold">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-8" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Nama Produk</label>
                <input type="text" name="name" required class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:bg-white transition-all">
            </div>
            
            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Merek (Brand)</label>
                <input type="text" name="brand" class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:bg-white transition-all">
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Kategori</label>
                <input type="text" name="category" class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:bg-white transition-all">
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Stok Awal</label>
                <input type="number" name="stock" required min="0" class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:bg-white transition-all">
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Harga (Rp)</label>
                <input type="number" name="price" required min="0" class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:bg-white transition-all">
            </div>
            
            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Gambar URL (Opsional)</label>
                <input type="text" name="image" class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:bg-white transition-all" placeholder="/images/default.png">
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Deskripsi Produk</label>
            <textarea name="description" rows="4" class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:bg-white transition-all"></textarea>
        </div>

        <div class="pt-6">
            <button type="submit" class="bg-primary text-white px-10 py-5 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-dark transition-all shadow-xl shadow-primary/30 flex items-center justify-center gap-4 w-full md:w-auto">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                SIMPAN PRODUK & STOK
            </button>
        </div>
    </form>
</div>
@endsection
