@extends('admin.layouts.admin')

@section('title', 'Admin Dashboard')

@section('header_title')
    Statistik <br> <span class="text-primary tracking-normal uppercase italic">Toko Saya</span>
@endsection

@section('header_subtitle', 'Ringkasan performa penjualan FootballShop hari ini.')

@section('content')
    <!-- KPI GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="bg-white p-8 rounded-[2.5rem] space-y-6 premium-shadow transform hover:-translate-y-1 transition-all border-b-4 border-primary">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic leading-none">Total Pendapatan</p>
            <h3 class="text-3xl font-black italic text-dark tracking-tighter leading-none">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
                <span class="inline-block text-[10px] font-black text-primary italic uppercase tracking-widest">LIVE DATA</span>
            </div>
        </div>
        <div class="bg-white p-8 rounded-[2.5rem] space-y-6 premium-shadow transform hover:-translate-y-1 transition-all">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic leading-none">Total Pesanan</p>
            <h3 class="text-3xl font-black italic text-dark tracking-tighter leading-none">{{ $totalOrders }} Pesanan</h3>
            <span class="inline-block text-[10px] font-black text-slate-400 italic uppercase tracking-widest">VOLUME TRANSAKSI</span>
        </div>
        <div class="bg-white p-8 rounded-[2.5rem] space-y-6 premium-shadow transform hover:-translate-y-1 transition-all border-b-4 border-primary">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic leading-none">Jumlah Pelanggan</p>
            <h3 class="text-3xl font-black italic text-dark tracking-tighter leading-none">{{ $totalUsers }} Member</h3>
            <div class="flex items-center gap-2 text-primary">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"></path></svg>
                <span class="inline-block text-[10px] font-black italic uppercase tracking-widest">GROWTH</span>
            </div>
        </div>
        <div class="bg-white p-8 rounded-[2.5rem] space-y-6 premium-shadow border-2 border-red-500/10 transform hover:-translate-y-1 transition-all">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic leading-none">Peringatan Stok</p>
            <h3 class="text-3xl font-black italic {{ $stockWarnings > 0 ? 'text-red-600' : 'text-slate-400' }} tracking-tighter leading-none">{{ $stockWarnings }} HABIS</h3>
            <span class="inline-block text-[10px] font-black {{ $stockWarnings > 0 ? 'text-red-600/50' : 'text-slate-400/50' }} italic tracking-widest uppercase">{{ $stockWarnings > 0 ? 'Segera Restock!' : 'Stok Aman' }}</span>
        </div>
    </div>

    <!-- CHARTS & LISTS -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-12">
        <!-- PERFORMANCE -->
        <div class="xl:col-span-2 bg-white rounded-[3rem] p-12 premium-shadow space-y-12">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-4">
                    <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark underline decoration-primary decoration-4 underline-offset-8">Grafik Penjualan</h2>
                    <p class="text-sm font-bold italic text-slate-400">Total Pendapatan (Periode): <span id="periodTotal" class="text-primary font-black ml-2 uppercase">Rp {{ number_format($yearlyTotal, 0, ',', '.') }}</span></p>
                </div>
                <div class="flex gap-4">
                    <select id="chartPeriod" class="bg-slate-50 text-[10px] font-black uppercase italic tracking-widest border border-slate-100 rounded-full px-5 py-2 focus:outline-none focus:ring-4 focus:ring-primary/10 transition-all cursor-pointer">
                        <option value="yearly">Penjualan Tahun Ini</option>
                        <option value="monthly">Penjualan Bulan Ini</option>
                    </select>
                </div>
            </div>
            
            <div class="h-96 relative">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    // Register the datalabels plugin
    Chart.register(ChartDataLabels);
    
    // Data Preparation
    const yearlyLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const yearlyData = @json($monthlySales);
    const yearlyTotal = 'Rp {{ number_format($yearlyTotal, 0, ',', '.') }}';
    
    const monthlyLabels = Array.from({length: {{ $daysInMonth }}}, (_, i) => (i + 1).toString());
    const monthlyData = @json($dailySales);
    const monthlyTotal = 'Rp {{ number_format($monthlyTotal, 0, ',', '.') }}';

    function formatNumber(value) {
        if (value >= 1000000) return (value/1000000).toFixed(1) + 'jt';
        if (value >= 1000) return (value/1000).toFixed(0) + 'rb';
        if (value === 0) return '';
        return value.toLocaleString();
    }

    let currentChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: yearlyLabels,
            datasets: [{
                label: 'Penjualan',
                data: yearlyData,
                backgroundColor: '#0077ff',
                borderRadius: 12,
                hoverBackgroundColor: '#0B0E14',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: {
                    top: 30 // Space for datalabels
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + formatNumber(value);
                        },
                        font: { family: 'Outfit', weight: '900', size: 10 },
                        color: '#94a3b8'
                    },
                    grid: { display: false }
                },
                x: {
                    ticks: {
                        font: { family: 'Outfit', weight: '900', size: 10 },
                        color: '#94a3b8'
                    },
                    grid: { display: false }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0B0E14',
                    titleFont: { family: 'Outfit', weight: '900' },
                    bodyFont: { family: 'Outfit' },
                    padding: 12,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + context.raw.toLocaleString();
                        }
                    }
                },
                datalabels: {
                    anchor: 'end',
                    align: 'top',
                    formatter: function(value) {
                        return formatNumber(value);
                    },
                    color: '#0077ff',
                    font: {
                        family: 'Outfit',
                        weight: '900',
                        size: 9
                    },
                    offset: 4
                }
            }
        }
    });

    // Toggle Logic
    document.getElementById('chartPeriod').addEventListener('change', function(e) {
        const periodTotal = document.getElementById('periodTotal');
        if (e.target.value === 'yearly') {
            currentChart.data.labels = yearlyLabels;
            currentChart.data.datasets[0].data = yearlyData;
            periodTotal.innerText = yearlyTotal;
        } else {
            currentChart.data.labels = monthlyLabels;
            currentChart.data.datasets[0].data = monthlyData;
            periodTotal.innerText = monthlyTotal;
        }
        currentChart.update();
    });
});
</script>
@endpush

        <!-- LIVE INTEL -->
        <div class="bg-white rounded-[3rem] p-12 premium-shadow space-y-10">
            <h2 class="text-2xl font-black italic uppercase tracking-tighter text-dark">Aktivitas Terbaru</h2>
            <div class="space-y-8">
                <div class="flex items-start gap-6 group">
                    <div class="w-10 h-10 rounded-2xl bg-primary/5 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all transform group-hover:rotate-12">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div class="space-y-1 pt-1">
                        <p class="text-xs font-black italic text-dark uppercase leading-none">Pelanggan Baru</p>
                        <p class="text-[10px] text-slate-400 font-bold italic uppercase tracking-tight">Budi Santoso mendaftar</p>
                    </div>
                </div>
                <div class="flex items-start gap-6 group">
                    <div class="w-10 h-10 rounded-2xl bg-primary/5 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all transform group-hover:-rotate-12">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path><path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div class="space-y-1 pt-1">
                        <p class="text-xs font-black italic text-dark uppercase leading-none">Pesanan Masuk</p>
                        <p class="text-[10px] text-slate-400 font-bold italic uppercase tracking-tight">Pesanan #1204 - Berhasil Terbayar</p>
                    </div>
                </div>
                <div class="flex items-start gap-6 group">
                    <div class="w-10 h-10 rounded-2xl bg-red-500/5 flex items-center justify-center text-red-500 group-hover:bg-red-500 group-hover:text-white transition-all transform group-hover:scale-110">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div class="space-y-1 pt-1">
                        <p class="text-xs font-black italic text-red-600 uppercase leading-none">Peringatan Stok</p>
                        <p class="text-[10px] text-slate-400 font-bold italic uppercase tracking-tight underline decoration-red-500/20">Adidas F50 • Tersisa 5 Unit</p>
                    </div>
                </div>
            </div>
            <a href="{{ route('categories.index') }}" class="bg-primary text-white px-12 py-5 rounded-full font-black text-xs uppercase tracking-widest hover:bg-white hover:text-primary transition-all shadow-xl shadow-primary/20">
                LIHAT KATEGORI
            </a>
        </div>
    </div>
@endsection