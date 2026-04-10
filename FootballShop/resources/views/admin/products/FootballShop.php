@extends('admin.layouts.admin')

@section('title', 'Edit Produk')

@section('header_title')
Edit <br> <span class="text-primary tracking-normal uppercase italic">Produk</span>
@endsection

@section('header_subtitle', 'Perbarui detail produk atau sesuaikan jumlah stok.')

@section('content')
<div class="bg-white rounded-[3rem] p-12 premium-shadow max-w-4xl border border-slate-100">
    <div class="flex items-center justify-between mb-10 border-b-2 border-slate-50 pb-6">
        <h2
            class="text-2xl font-black italic uppercase tracking-tighter text-dark underline decoration-primary decoration-4 underline-offset-8">
            Edit Informasi Produk</h2>
        <a href="{{ route('admin.products.index') }}"
            class="text-[10px] font-black uppercase text-slate-400 hover:text-primary transition-colors tracking-widest italic flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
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

    <form action="{{ route('admin.products.update', $product) }}" method="POST" class="space-y-8"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Nama
                    Produk</label>
                <input type="text" name="name" value="{{ $product->name }}" required
                    class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:bg-white transition-all">
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Merek
                    (Brand)</label>
                <input type="text" name="brand" value="{{ $product->brand }}"
                    class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:bg-white transition-all">
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Kategori</label>
                <input type="text" name="category" value="{{ $product->category }}"
                    class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:bg-white transition-all">
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Sisa Stok Saat
                    Ini</label>
                <input type="number" name="stock" value="{{ $product->stock }}" required min="0"
                    class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:bg-white transition-all">
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Harga (Rp)</label>
                <input type="number" name="price" value="{{ $product->price }}" required min="0"
                    class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:bg-white transition-all">
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Gambar URL</label>
                <input type="text" name="image" value="{{ $product->image }}"
                    class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:bg-white transition-all"
                    placeholder="/images/default.png">
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Deskripsi
                Produk</label>
            <textarea name="description" rows="4"
                class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:bg-white transition-all">{{ $product->description }}</textarea>
        </div>

        <div class="pt-6 flex gap-4">
            <button type="submit"
                class="bg-primary text-white px-10 py-5 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-dark transition-all shadow-xl shadow-primary/30 flex items-center justify-center gap-4 w-full md:w-auto">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                    </path>
                </svg>
                PERBARUI PRODUK & STOK
            </button>
        </div>
    </form>
</div>
@endsection