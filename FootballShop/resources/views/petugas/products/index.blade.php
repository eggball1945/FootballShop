@extends('petugas.layouts.petugas')

@section('title', 'Manajemen Stok Kasir')

@section('header_title')
    Manajemen <br> <span class="text-primary tracking-normal uppercase italic">Stok</span>
@endsection

@section('header_subtitle', 'Perbarui dan kelola persediaan barang di toko fisik secepat kilat.')

@section('content')
<div class="bg-white rounded-[3rem] p-12 premium-shadow space-y-10 border-t-8 border-primary">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark underline decoration-primary decoration-4 underline-offset-8">Inventaris Cepat</h2>
    </div>

    @if(session('success'))
        <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl mb-4 italic font-bold">
            {{ session('success') }}
        </div>
    @endif
    
    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-xl mb-4 italic font-bold">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b-2 border-slate-100">
                    <th class="py-4 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Produk</th>
                    <th class="py-4 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest italic w-1/4">Sisa Stok</th>
                    <th class="py-4 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest italic text-right w-1/4">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr class="border-b border-slate-50 hover:bg-slate-50 transition-colors group">
                    <td class="py-4 px-6 text-sm font-bold italic text-dark flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        </div>
                        <div class="uppercase leading-tight">{{ $product->name }}</div>
                    </td>
                    <form action="{{ route('petugas.products.updateStock', $product) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <td class="py-4 px-6">
                            <input type="number" name="stock" value="{{ $product->stock ?? 0 }}" min="0" class="w-24 bg-white border-2 border-slate-200 rounded-xl px-3 py-2 text-sm font-bold text-dark focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-center">
                        </td>
                        <td class="py-4 px-6 text-right">
                            <button type="submit" class="inline-block bg-primary text-white px-5 py-2.5 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-dark transition-all transform hover:scale-105 active:scale-95">
                                Simpan Stok
                            </button>
                        </td>
                    </form>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="py-10 text-center text-slate-400 text-xs font-bold italic uppercase tracking-widest">Belum ada produk untuk dikelola.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-6">
        {{ $products->links() }}
    </div>
</div>
@endsection
