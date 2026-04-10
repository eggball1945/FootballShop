@extends('user.layouts.user')

@section('title', 'Instruksi Pembayaran - FootballShop')

@section('content')
<div class="bg-white min-h-screen py-20 px-6 md:px-12">
    <div class="max-w-4xl mx-auto">
        <!-- HEADER -->
        <div class="text-center space-y-6 mb-16">
            <div class="inline-flex items-center gap-3 px-4 py-2 bg-primary/10 rounded-full">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-primary"></span>
                </span>
                <span class="text-[10px] font-black uppercase tracking-widest italic text-primary">Pesanan Berhasil Dibuat</span>
            </div>
            <h1 class="text-5xl md:text-7xl font-black italic uppercase tracking-tighter text-dark leading-none">SELESAIKAN <br> <span class="text-primary">PEMBAYARAN</span></h1>
            <p class="text-slate-400 text-sm font-bold italic tracking-tight">Terima kasih, {{ $order->shipping_name }}. Pesanan Anda #{{ $order->order_number }} telah kami terima.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- LEFT: INSTRUCTIONS -->
            <div class="space-y-10">
                <div class="bg-slate-50 rounded-[3rem] p-10 border border-slate-100 shadow-sm space-y-8">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-black italic uppercase tracking-tighter text-dark">Detail Pembayaran</h2>
                        <span class="px-4 py-1.5 bg-dark text-white text-[9px] font-black rounded-full uppercase tracking-widest italic">
                            {{ $order->payment_method === 'bank' ? 'Transfer Bank' : 'COD' }}
                        </span>
                    </div>

                    @if($order->payment_method === 'bank')
                    <div class="space-y-6">
                        <div class="p-6 bg-white rounded-2xl border border-slate-100 space-y-4">
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic leading-none">Bank Tujuan</p>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center font-black italic text-white shadow-lg shadow-primary/20">B</div>
                                <div>
                                    <p class="font-black italic text-dark leading-none uppercase">BANK ELITE INDONESIA</p>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">Cabang Utama Jakarta</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 bg-white rounded-2xl border border-slate-100 space-y-4">
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic leading-none">Nomor Rekening</p>
                            <div class="flex items-center justify-between">
                                <span class="text-2xl font-black italic text-dark tracking-tighter">9876 5432 10</span>
                                <button class="text-[10px] font-black uppercase tracking-widest italic text-primary hover:underline">Salin</button>
                            </div>
                        </div>

                        <div class="p-6 bg-white rounded-2xl border border-slate-100 space-y-4">
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic leading-none">Atas Nama</p>
                            <p class="font-black italic text-dark uppercase tracking-tight">PT FOOTBALLSHOP ELITE PERFORMANCE</p>
                        </div>
                    </div>
                    @else
                    <div class="p-8 bg-white rounded-3xl border border-slate-100 space-y-4">
                        <div class="w-12 h-12 bg-primary/10 rounded-2xl flex items-center justify-center text-primary">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <p class="text-sm font-bold italic text-slate-600 leading-relaxed">Silakan siapkan uang tunai sebesar pas dengan total belanja Anda. Kurir mitra elite kami akan menagih saat pesanan sampai di tujuan.</p>
                    </div>
                    @endif
                </div>

                <div class="p-8 border-2 border-dashed border-slate-200 rounded-[2.5rem] flex items-center gap-6">
                    <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <p class="text-[10px] font-black uppercase tracking-widest italic text-slate-400">Batas Waktu: <span class="text-dark">23 Jam 59 Menit</span> untuk pembayaran</p>
                </div>
            </div>

            <!-- RIGHT: SUMMARY -->
            <div class="space-y-6">
                <div class="bg-dark rounded-[3rem] p-10 text-white space-y-8 flex flex-col justify-between h-full">
                    <div class="space-y-6">
                        <h3 class="text-xl font-black italic uppercase tracking-tighter text-white">Ringkasan Tagihan</h3>
                        <div class="space-y-4 border-t border-white/10 pt-6">
                            @foreach($order->items as $item)
                            <div class="flex justify-between items-center text-xs font-bold italic">
                                <span class="text-slate-400">{{ $item->quantity }}x {{ $item->product_name }}</span>
                                <span>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-6 pt-6 border-t border-white/10">
                        @if(session('success'))
                            <div class="bg-primary/20 text-primary p-4 rounded-xl text-[10px] font-black italic mb-4 uppercase tracking-widest leading-relaxed">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="flex justify-between items-end">
                            <span class="text-[10px] font-black uppercase tracking-widest italic text-slate-400">Total Pembayaran</span>
                            <span class="text-3xl font-black italic text-primary tracking-tighter">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                        
                        @if($order->payment_method === 'bank' && $order->payment_status === 'unpaid')
                            <form action="{{ route('user.orders.uploadPaymentProof', $order) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                                @csrf
                                <div class="space-y-4">
                                    <div class="relative group">
                                        <input type="file" name="payment_proof" id="payment_proof_payment" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                        <div class="w-full bg-white/5 border-2 border-dashed border-white/10 rounded-2xl p-6 flex flex-col items-center justify-center gap-2 group-hover:border-primary group-hover:bg-white/10 transition-all">
                                            <svg class="w-8 h-8 text-white/20 group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <span class="text-[10px] font-black uppercase tracking-widest text-white/40 group-hover:text-primary" id="file-name-display-payment">Sertakan Bukti Transfer</span>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="w-full bg-primary text-white py-5 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-white hover:text-dark transition-all text-center italic shadow-xl shadow-primary/20">
                                    UNGGAH & KONFIRMASI
                                </button>
                            </form>
                            <script>
                                document.getElementById('payment_proof_payment').addEventListener('change', function(e) {
                                    const fileName = e.target.files[0] ? e.target.files[0].name : 'Sertakan Bukti Transfer';
                                    document.getElementById('file-name-display-payment').innerText = fileName;
                                });
                            </script>
                        @elseif($order->payment_status === 'pending_confirmation')
                            <div class="w-full bg-slate-800 text-slate-400 py-5 rounded-2xl font-black text-[10px] uppercase tracking-widest text-center italic border border-white/5">
                                MENUNGGU VERIFIKASI ADMIN
                            </div>
                        @elseif($order->payment_status === 'paid')
                            <div class="w-full bg-emerald-500/20 text-emerald-500 py-5 rounded-2xl font-black text-[10px] uppercase tracking-widest text-center italic border border-emerald-500/10">
                                PEMBAYARAN BERHASIL (LUNAS)
                            </div>
                        @endif

                        <a href="{{ route('user.orders') }}" class="block w-full bg-white/5 text-slate-400 py-5 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-white/10 hover:text-white transition-all text-center italic">Cek Status Pesanan Saya</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-20 text-center">
            <p class="text-[10px] font-black uppercase tracking-widest italic text-slate-300">Butuh Bantuan? Hubungi Elite Support 24/7 di +62 800 1234 5678</p>
        </div>
    </div>
</div>
@endsection
