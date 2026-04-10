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
        <div class="xl:col-span-3 bg-white rounded-[3rem] p-12 premium-shadow space-y-12">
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
@endsection