<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $order->order_number }} - FootballShop</title>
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
            padding: 40px;
        }

        /* Header */
        .header {
            display: table;
            width: 100%;
            margin-bottom: 35px;
        }

        .header-left {
            display: table-cell;
            vertical-align: top;
            width: 50%;
        }

        .header-right {
            display: table-cell;
            vertical-align: top;
            width: 50%;
            text-align: right;
        }

        .logo {
            font-size: 32px;
            font-weight: 900;
            color: #0B0E14;
            letter-spacing: -1px;
        }

        .logo span {
            color: #2563eb;
        }

        .company-info {
            font-size: 9px;
            color: #94a3b8;
            margin-top: 6px;
            line-height: 1.8;
        }

        .invoice-title {
            font-size: 36px;
            font-weight: 900;
            color: #2563eb;
            text-transform: uppercase;
            letter-spacing: 4px;
        }

        .invoice-number {
            font-size: 14px;
            font-weight: 700;
            color: #1a1a2e;
            margin-top: 8px;
        }

        .invoice-date {
            font-size: 10px;
            color: #94a3b8;
            margin-top: 4px;
        }

        /* Divider */
        .divider {
            border: none;
            border-top: 3px solid #2563eb;
            margin: 25px 0;
        }

        .divider-thin {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 15px 0;
        }

        /* Info Grid */
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }

        .info-card {
            display: table-cell;
            vertical-align: top;
            width: 33%;
            padding-right: 15px;
        }

        .info-card:last-child {
            padding-right: 0;
        }

        .info-card-header {
            font-size: 8px;
            font-weight: 700;
            color: #2563eb;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
            padding-bottom: 6px;
            border-bottom: 2px solid #dbeafe;
        }

        .info-label {
            font-size: 8px;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }

        .info-value {
            font-size: 11px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 10px;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .items-table thead th {
            background: #1a1a2e;
            color: #ffffff;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 12px 10px;
            text-align: left;
        }

        .items-table thead th:first-child {
            border-radius: 8px 0 0 0;
        }

        .items-table thead th:last-child {
            border-radius: 0 8px 0 0;
        }

        .items-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
        }

        .items-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .items-table tbody td {
            padding: 10px;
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

        /* Product Info */
        .product-name {
            font-weight: 700;
            font-size: 11px;
            color: #1a1a2e;
        }

        .product-meta {
            font-size: 8px;
            color: #94a3b8;
            margin-top: 2px;
        }

        /* Totals Section */
        .totals-section {
            display: table;
            width: 100%;
            margin-top: 10px;
        }

        .totals-spacer {
            display: table-cell;
            width: 55%;
        }

        .totals-content {
            display: table-cell;
            width: 45%;
        }

        .totals-row {
            display: table;
            width: 100%;
            padding: 6px 0;
        }

        .totals-row-label {
            display: table-cell;
            font-size: 10px;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            vertical-align: middle;
        }

        .totals-row-value {
            display: table-cell;
            text-align: right;
            font-size: 11px;
            font-weight: 700;
            color: #1a1a2e;
            vertical-align: middle;
        }

        .grand-total-box {
            background: #eff6ff;
            border: 2px solid #2563eb;
            border-radius: 10px;
            padding: 15px;
            margin-top: 10px;
            display: table;
            width: 100%;
        }

        .grand-total-label {
            display: table-cell;
            font-size: 12px;
            font-weight: 700;
            color: #2563eb;
            text-transform: uppercase;
            letter-spacing: 2px;
            vertical-align: middle;
        }

        .grand-total-value {
            display: table-cell;
            text-align: right;
            font-size: 20px;
            font-weight: 900;
            color: #1a1a2e;
            vertical-align: middle;
        }

        /* Status Badge */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 9px;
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

        /* Footer */
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #e2e8f0;
        }

        .footer-grid {
            display: table;
            width: 100%;
        }

        .footer-col {
            display: table-cell;
            vertical-align: top;
        }

        .footer-text {
            font-size: 8px;
            color: #94a3b8;
            line-height: 1.8;
        }

        .footer-thank {
            font-size: 14px;
            font-weight: 900;
            color: #2563eb;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 8px;
        }

        .signature-area {
            text-align: center;
            padding-top: 20px;
        }

        .signature-line {
            border-bottom: 1px solid #1a1a2e;
            width: 150px;
            margin: 40px auto 5px auto;
        }

        .signature-name {
            font-size: 10px;
            font-weight: 700;
            color: #1a1a2e;
        }

        .signature-role {
            font-size: 8px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <div class="header-left">
                <div class="logo">FOOTBALL<span>SHOP</span></div>
                <div class="company-info">
                    Toko Sepatu Sepak Bola Terlengkap<br>
                    Indonesia
                </div>
            </div>
            <div class="header-right">
                <div class="invoice-title">INVOICE</div>
                <div class="invoice-number">#{{ $order->order_number }}</div>
                <div class="invoice-date">Tanggal: {{ $order->created_at->format('d M Y, H:i') }}</div>
            </div>
        </div>

        <hr class="divider">

        {{-- Customer & Shipping Info --}}
        <div class="info-grid">
            <div class="info-card">
                <div class="info-card-header">Informasi Pelanggan</div>
                <div class="info-label">Nama Akun</div>
                <div class="info-value">{{ $order->user->name ?? 'User' }}</div>
                <div class="info-label">Email</div>
                <div class="info-value">{{ $order->user->email ?? '-' }}</div>
            </div>
            <div class="info-card">
                <div class="info-card-header">Detail Pengiriman</div>
                <div class="info-label">Penerima</div>
                <div class="info-value">{{ $order->shipping_name }}</div>
                <div class="info-label">No. Telepon</div>
                <div class="info-value">{{ $order->shipping_phone }}</div>
                <div class="info-label">Alamat</div>
                <div class="info-value">{{ $order->shipping_address }}</div>
            </div>
            <div class="info-card">
                <div class="info-card-header">Status Pembayaran</div>
                <div class="info-label">Metode</div>
                <div class="info-value">{{ $order->payment_method === 'bank' ? 'Transfer Bank' : 'COD (Bayar di Tempat)' }}</div>
                <div class="info-label">Status</div>
                <div class="info-value">
                    @php
                        $payBadge = match($order->payment_status) {
                            'paid' => 'badge-paid',
                            'pending_confirmation' => 'badge-pending',
                            default => 'badge-unpaid',
                        };
                        $payLabel = match($order->payment_status) {
                            'paid' => 'Lunas',
                            'pending_confirmation' => 'Menunggu Konfirmasi',
                            default => 'Belum Bayar',
                        };
                    @endphp
                    <span class="badge {{ $payBadge }}">{{ $payLabel }}</span>
                </div>
                <div class="info-label" style="margin-top: 6px;">Status Pesanan</div>
                <div class="info-value">
                    @php
                        $statusLabel = match($order->status) {
                            'pending' => 'Menunggu',
                            'processing' => 'Diproses',
                            'shipping' => 'Terkirim',
                            'delivered' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                            default => $order->status,
                        };
                    @endphp
                    {{ $statusLabel }}
                </div>
            </div>
        </div>

        {{-- Items Table --}}
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 40%;">Produk</th>
                    <th style="width: 15%;" class="text-center">Qty</th>
                    <th style="width: 20%;" class="text-right">Harga Satuan</th>
                    <th style="width: 20%;" class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <div class="product-name">{{ $item->product_name }}</div>
                        <div class="product-meta">{{ $item->brand ?? '' }} {{ $item->category ? '• ' . $item->category : '' }}</div>
                    </td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="text-right font-bold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Totals --}}
        <div class="totals-section">
            <div class="totals-spacer"></div>
            <div class="totals-content">
                <div class="totals-row">
                    <div class="totals-row-label">Subtotal ({{ $order->items->sum('quantity') }} item)</div>
                    <div class="totals-row-value">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                </div>
                <hr class="divider-thin">
                <div class="totals-row">
                    <div class="totals-row-label">Ongkos Kirim</div>
                    <div class="totals-row-value">Gratis</div>
                </div>
                <div class="grand-total-box">
                    <div class="grand-total-label">Grand Total</div>
                    <div class="grand-total-value">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <div class="footer-grid">
                <div class="footer-col" style="width: 50%;">
                    <div class="footer-thank">Terima Kasih!</div>
                    <div class="footer-text">
                        Dokumen ini merupakan bukti transaksi yang sah.<br>
                        Digenerate secara otomatis oleh sistem FootballShop.<br>
                        © {{ date('Y') }} FootballShop — All rights reserved.
                    </div>
                </div>
                <div class="footer-col" style="width: 50%;">
                    <div class="signature-area">
                        <div class="signature-line"></div>
                        <div class="signature-name">{{ $generatedBy }}</div>
                        <div class="signature-role">Petugas Operasional</div>
                        <div class="footer-text" style="margin-top: 5px; text-align: center;">{{ $generatedAt }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
