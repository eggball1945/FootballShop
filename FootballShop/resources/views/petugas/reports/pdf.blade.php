<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembayaran - FootballShop</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1a1a2e;
            line-height: 1.5;
            background: #ffffff;
        }

        .container {
            padding: 30px;
        }

        /* Header */
        .header {
            display: table;
            width: 100%;
            margin-bottom: 30px;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
        }

        .header-left {
            display: table-cell;
            vertical-align: middle;
            width: 60%;
        }

        .header-right {
            display: table-cell;
            vertical-align: middle;
            width: 40%;
            text-align: right;
        }

        .logo {
            font-size: 28px;
            font-weight: 900;
            color: #0B0E14;
            letter-spacing: -1px;
        }

        .logo span {
            color: #2563eb;
        }

        .company-info {
            font-size: 10px;
            color: #64748b;
            margin-top: 4px;
        }

        .report-title {
            font-size: 20px;
            font-weight: 900;
            color: #2563eb;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .report-subtitle {
            font-size: 9px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-top: 4px;
        }

        /* Meta Info */
        .meta-row {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .meta-col {
            display: table-cell;
            vertical-align: top;
        }

        .meta-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 16px;
            margin-right: 10px;
        }

        .meta-label {
            font-size: 8px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 2px;
        }

        .meta-value {
            font-size: 11px;
            font-weight: 700;
            color: #1a1a2e;
        }

        /* Summary Cards */
        .summary-row {
            display: table;
            width: 100%;
            margin-bottom: 25px;
        }

        .summary-card {
            display: table-cell;
            padding: 12px;
            text-align: center;
            vertical-align: middle;
        }

        .summary-card-inner {
            background: #f0f9ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 15px 10px;
        }

        .summary-card-inner.green {
            background: #f0fdf4;
            border-color: #bbf7d0;
        }

        .summary-card-inner.amber {
            background: #fffbeb;
            border-color: #fde68a;
        }

        .summary-card-inner.slate {
            background: #f8fafc;
            border-color: #e2e8f0;
        }

        .summary-amount {
            font-size: 16px;
            font-weight: 900;
            color: #1a1a2e;
        }

        .summary-label {
            font-size: 8px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 3px;
        }

        .summary-count {
            font-size: 9px;
            color: #94a3b8;
            font-weight: 600;
            margin-top: 2px;
        }

        /* Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .data-table thead th {
            background: #1a1a2e;
            color: #ffffff;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 10px 8px;
            text-align: left;
        }

        .data-table thead th:first-child {
            border-radius: 6px 0 0 0;
        }

        .data-table thead th:last-child {
            border-radius: 0 6px 0 0;
        }

        .data-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
        }

        .data-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .data-table tbody td {
            padding: 8px;
            font-size: 10px;
            vertical-align: middle;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .font-bold {
            font-weight: 700;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 7px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .badge-paid {
            background: #dcfce7;
            color: #166534;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-unpaid {
            background: #f1f5f9;
            color: #475569;
        }

        .badge-processing {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-shipping {
            background: #f3e8ff;
            color: #7c3aed;
        }

        .badge-delivered {
            background: #dcfce7;
            color: #166534;
        }

        .badge-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-default {
            background: #f1f5f9;
            color: #475569;
        }

        /* Totals */
        .totals-row {
            display: table;
            width: 100%;
            background: #f0f9ff;
            border: 2px solid #2563eb;
            border-radius: 10px;
            padding: 15px 20px;
            margin-top: 15px;
        }

        .totals-cell {
            display: table-cell;
            vertical-align: middle;
        }

        .totals-label {
            font-size: 10px;
            font-weight: 700;
            color: #2563eb;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .totals-amount {
            font-size: 18px;
            font-weight: 900;
            color: #1a1a2e;
            text-align: right;
        }

        /* Footer */
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            display: table;
            width: 100%;
        }

        .footer-left {
            display: table-cell;
            vertical-align: middle;
            width: 60%;
        }

        .footer-right {
            display: table-cell;
            vertical-align: middle;
            width: 40%;
            text-align: right;
        }

        .footer-text {
            font-size: 8px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <div class="header-left">
                <div class="logo">FOOTBALL<span>SHOP</span></div>
                <div class="company-info">Toko Sepatu Sepak Bola Terlengkap • Indonesia</div>
            </div>
            <div class="header-right">
                <div class="report-title">Laporan Pembayaran</div>
                <div class="report-subtitle">Payment Report Document</div>
            </div>
        </div>

        {{-- Meta Information --}}
        <div class="meta-row">
            <div class="meta-col" style="width: 25%;">
                <div class="meta-box">
                    <div class="meta-label">Digenerate Oleh</div>
                    <div class="meta-value">{{ $generatedBy }}</div>
                </div>
            </div>
            <div class="meta-col" style="width: 25%;">
                <div class="meta-box">
                    <div class="meta-label">Tanggal Cetak</div>
                    <div class="meta-value">{{ $generatedAt }}</div>
                </div>
            </div>
            <div class="meta-col" style="width: 25%;">
                <div class="meta-box">
                    <div class="meta-label">Periode</div>
                    <div class="meta-value">
                        @if($filters['date_from'] && $filters['date_to'])
                            {{ \Carbon\Carbon::parse($filters['date_from'])->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($filters['date_to'])->format('d/m/Y') }}
                        @elseif($filters['date_from'])
                            Dari {{ \Carbon\Carbon::parse($filters['date_from'])->format('d/m/Y') }}
                        @elseif($filters['date_to'])
                            Sampai {{ \Carbon\Carbon::parse($filters['date_to'])->format('d/m/Y') }}
                        @else
                            Semua Periode
                        @endif
                    </div>
                </div>
            </div>
            <div class="meta-col" style="width: 25%;">
                <div class="meta-box">
                    <div class="meta-label">Total Transaksi</div>
                    <div class="meta-value">{{ $orders->count() }} pesanan</div>
                </div>
            </div>
        </div>

        {{-- Summary --}}
        <div class="summary-row">
            <div class="summary-card" style="width: 33%;">
                <div class="summary-card-inner green">
                    <div class="summary-amount">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
                    <div class="summary-label">Total Lunas</div>
                    <div class="summary-count">{{ $orders->where('payment_status', 'paid')->count() }} transaksi</div>
                </div>
            </div>
            <div class="summary-card" style="width: 33%;">
                <div class="summary-card-inner amber">
                    <div class="summary-amount">Rp {{ number_format($totalPendingConfirmation, 0, ',', '.') }}</div>
                    <div class="summary-label">Menunggu Konfirmasi</div>
                    <div class="summary-count">{{ $orders->where('payment_status', 'pending_confirmation')->count() }} transaksi</div>
                </div>
            </div>
            <div class="summary-card" style="width: 34%;">
                <div class="summary-card-inner slate">
                    <div class="summary-amount">Rp {{ number_format($totalPending, 0, ',', '.') }}</div>
                    <div class="summary-label">Belum Bayar</div>
                    <div class="summary-count">{{ $orders->where('payment_status', 'pending')->count() }} transaksi</div>
                </div>
            </div>
        </div>

        {{-- Table --}}
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 12%;">No. Order</th>
                    <th style="width: 16%;">Pelanggan</th>
                    <th style="width: 10%;">Tanggal</th>
                    <th style="width: 8%;">Metode</th>
                    <th style="width: 8%;">Items</th>
                    <th style="width: 14%;" class="text-right">Total</th>
                    <th style="width: 14%;" class="text-center">Status Bayar</th>
                    <th style="width: 14%;" class="text-center">Status Order</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $index => $order)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="font-bold">#{{ $order->order_number }}</td>
                    <td>
                        {{ $order->shipping_name ?? ($order->user->name ?? 'User') }}<br>
                        <span style="color: #94a3b8; font-size: 8px;">{{ $order->shipping_phone ?? '-' }}</span>
                    </td>
                    <td>{{ $order->created_at->format('d/m/Y') }}<br><span style="color: #94a3b8; font-size: 8px;">{{ $order->created_at->format('H:i') }}</span></td>
                    <td>{{ $order->payment_method === 'bank' ? 'Transfer' : 'COD' }}</td>
                    <td class="text-center">{{ $order->items->count() }}</td>
                    <td class="text-right font-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="text-center">
                        @php
                            $payBadge = match($order->payment_status) {
                                'paid' => 'badge-paid',
                                'pending_confirmation' => 'badge-pending',
                                default => 'badge-unpaid',
                            };
                            $payLabel = match($order->payment_status) {
                                'paid' => 'Lunas',
                                'pending_confirmation' => 'Menunggu',
                                default => 'Belum Bayar',
                            };
                        @endphp
                        <span class="badge {{ $payBadge }}">{{ $payLabel }}</span>
                    </td>
                    <td class="text-center">
                        @php
                            $statusBadge = match($order->status) {
                                'pending' => 'badge-pending',
                                'processing' => 'badge-processing',
                                'shipping' => 'badge-shipping',
                                'delivered' => 'badge-delivered',
                                'cancelled' => 'badge-cancelled',
                                default => 'badge-default',
                            };
                            $statusLabel = match($order->status) {
                                'pending' => 'Menunggu',
                                'processing' => 'Diproses',
                                'shipping' => 'Terkirim',
                                'delivered' => 'Selesai',
                                'cancelled' => 'Batal',
                                default => $order->status,
                            };
                        @endphp
                        <span class="badge {{ $statusBadge }}">{{ $statusLabel }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Grand Total --}}
        <div class="totals-row">
            <div class="totals-cell" style="width: 60%;">
                <div class="totals-label">Grand Total Seluruh Transaksi</div>
            </div>
            <div class="totals-cell" style="width: 40%;">
                <div class="totals-amount">Rp {{ number_format($orders->sum('total_amount'), 0, ',', '.') }}</div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <div class="footer-left">
                <div class="footer-text">Dokumen ini digenerate secara otomatis oleh sistem FootballShop</div>
                <div class="footer-text" style="margin-top: 2px;">© {{ date('Y') }} FootballShop — Semua hak dilindungi undang-undang.</div>
            </div>
            <div class="footer-right">
                <div class="footer-text">Dicetak oleh: {{ $generatedBy }}</div>
                <div class="footer-text" style="margin-top: 2px;">{{ $generatedAt }}</div>
            </div>
        </div>
    </div>
</body>
</html>
