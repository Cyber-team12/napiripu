<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Analisis &amp; Omset Penjualan - NAPIRIPU</title>
    <style>
        @page {
            margin: 16mm 14mm 16mm 14mm;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            color: #1e293b;
            line-height: 1.45;
            margin: 0;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .brand-title {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: 0.5px;
            margin: 0 0 2px 0;
        }
        .brand-accent {
            color: #db2777;
        }
        .report-title {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            margin: 0;
        }
        .meta-box {
            text-align: right;
            font-size: 9px;
            color: #475569;
        }
        .meta-box strong {
            color: #0f172a;
        }
        .section-title {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #0f172a;
            border-left: 3px solid #db2777;
            padding-left: 7px;
            margin: 14px 0 8px 0;
        }
        .kpi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px 0;
            margin: 0 -6px 10px -6px;
        }
        .kpi-cell {
            width: 25%;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 8px 9px;
            vertical-align: top;
        }
        .kpi-label {
            font-size: 8px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .kpi-value {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 3px;
        }
        .kpi-value-accent {
            color: #be185d;
        }
        .kpi-hint {
            font-size: 8px;
            color: #64748b;
        }
        .two-col {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        .two-col > tbody > tr > td {
            vertical-align: top;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .data-table thead {
            display: table-header-group;
        }
        .data-table tr {
            page-break-inside: avoid;
        }
        .data-table th {
            background: #0f172a;
            color: #ffffff;
            font-size: 8.5px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 6px 7px;
            text-align: left;
            border: 1px solid #0f172a;
        }
        .data-table td {
            padding: 5.5px 7px;
            border: 1px solid #cbd5e1;
            font-size: 9px;
            color: #1e293b;
        }
        .data-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .mono {
            font-family: 'DejaVu Sans Mono', monospace;
        }
        .badge {
            display: inline-block;
            padding: 1.5px 5px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: 700;
            background: #e2e8f0;
            color: #0f172a;
        }
        .badge-paid {
            background: #dcfce7;
            color: #166534;
        }
        .empty-row {
            text-align: center;
            color: #64748b;
            padding: 12px 8px;
            font-style: italic;
        }
        .footer-note {
            margin-top: 14px;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            font-size: 8px;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
@php
    $idr = fn ($v) => 'Rp ' . number_format((int) ($v ?? 0), 0, ',', '.');
    $num = fn ($v) => number_format((int) ($v ?? 0), 0, ',', '.');
@endphp

    <table class="header-table">
        <tr>
            <td style="padding-bottom:8px;">
                <p class="brand-title">NAPI<span class="brand-accent">RIPU.</span></p>
                <p class="report-title">Laporan Analisis &amp; Omset Penjualan</p>
            </td>
            <td class="meta-box" style="padding-bottom:8px;">
                <div>Periode: <strong>{{ $period['label'] ?? 'Semua Periode' }}</strong></div>
                <div>Dicetak: <strong>{{ $period['generated_at'] ?? '-' }}</strong></div>
                <div>Oleh: <strong>{{ $exportedBy ?? 'Admin NAPIRIPU' }}</strong></div>
            </td>
        </tr>
    </table>

    <div class="section-title">Ringkasan Omset Penjualan</div>
    <table class="kpi-table">
        <tr>
            <td class="kpi-cell">
                <div class="kpi-label">Total Omset</div>
                <div class="kpi-value kpi-value-accent">{{ $idr($stats['total_revenue'] ?? 0) }}</div>
                <div class="kpi-hint">Total tagihan pesanan lunas (termasuk ongkir)</div>
            </td>
            <td class="kpi-cell">
                <div class="kpi-label">Omset Bersih Produk</div>
                <div class="kpi-value">{{ $idr($stats['net_product_revenue'] ?? 0) }}</div>
                <div class="kpi-hint">Kotor {{ $idr($stats['gross_product_revenue'] ?? 0) }} &middot; Diskon {{ $idr($stats['total_discount'] ?? 0) }}</div>
            </td>
            <td class="kpi-cell">
                <div class="kpi-label">Transaksi Sukses</div>
                <div class="kpi-value">{{ $num($stats['paid_orders_count'] ?? 0) }} pesanan</div>
                <div class="kpi-hint">Rata-rata: {{ $idr($stats['average_order_value'] ?? 0) }} / order</div>
            </td>
            <td class="kpi-cell">
                <div class="kpi-label">Unit &amp; Sisa Stok</div>
                <div class="kpi-value">{{ $num($stats['paid_units_sold'] ?? 0) }} terjual</div>
                <div class="kpi-hint">Stok katalog: {{ $num($stats['total_stock'] ?? 0) }} unit ({{ $num($stats['total_sku'] ?? 0) }} SKU)</div>
            </td>
        </tr>
    </table>

    <table class="two-col">
        <tr>
            <td style="width:54%; padding-right:8px;">
                <div class="section-title">Omset per Kategori</div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th class="text-right">Terjual</th>
                            <th class="text-right">Stok</th>
                            <th class="text-right">Omset Produk</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($byCategory as $cat)
                            <tr>
                                <td>{{ $cat['name'] }}</td>
                                <td class="text-right mono">{{ $num($cat['paid_units'] ?? $cat['sold'] ?? 0) }}</td>
                                <td class="text-right mono">{{ $num($cat['stock'] ?? 0) }}</td>
                                <td class="text-right mono">{{ $idr($cat['revenue'] ?? 0) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-row">Belum ada data kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </td>
            <td style="width:46%; padding-left:8px;">
                <div class="section-title">Omset per Metode Pembayaran</div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Metode</th>
                            <th class="text-right">Order</th>
                            <th class="text-right">Total Omset</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($byPaymentMethod as $pm)
                            <tr>
                                <td>{{ $pm['label'] }}</td>
                                <td class="text-right mono">{{ $num($pm['orders_count']) }}</td>
                                <td class="text-right mono">{{ $idr($pm['revenue']) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="empty-row">Belum ada transaksi lunas pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Status Pesanan (Periode)</th>
                            <th class="text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Terkonfirmasi / Lunas</td>
                            <td class="text-right mono">{{ $num($stats['paid_orders_count'] ?? 0) }}</td>
                        </tr>
                        <tr>
                            <td>Menunggu Pembayaran</td>
                            <td class="text-right mono">{{ $num($stats['pending_orders_count'] ?? 0) }}</td>
                        </tr>
                        <tr>
                            <td>Dibatalkan / Refund</td>
                            <td class="text-right mono">{{ $num($stats['cancelled_orders_count'] ?? 0) }}</td>
                        </tr>
                        <tr>
                            <td>Total Ongkos Kirim Lunas</td>
                            <td class="text-right mono">{{ $idr($stats['total_shipping'] ?? 0) }}</td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>

    <div class="section-title">Top 10 Produk &amp; Sisa Stok</div>
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width:26px;">#</th>
                <th>Produk</th>
                <th>Kategori</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Terjual</th>
                <th class="text-right">Omset Produk</th>
                <th class="text-right">Sisa Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topProducts as $idx => $p)
                <tr>
                    <td class="text-center mono">{{ $idx + 1 }}</td>
                    <td><strong>{{ $p['name'] }}</strong></td>
                    <td>{{ $p['category']['name'] ?? '-' }}</td>
                    <td class="text-right mono">{{ $idr($p['price'] ?? 0) }}</td>
                    <td class="text-right mono">{{ $num($p['paid_units'] ?? $p['sold_count'] ?? 0) }}</td>
                    <td class="text-right mono">{{ $idr($p['revenue'] ?? 0) }}</td>
                    <td class="text-right mono">{{ $num($p['stock'] ?? 0) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-row">Belum ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">Rincian Transaksi Penjualan (Omset)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>No. Order</th>
                <th>Tanggal (WIB)</th>
                <th>Customer</th>
                <th>Metode</th>
                <th class="text-right">Subtotal</th>
                <th class="text-right">Ongkir</th>
                <th class="text-right">Total</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $trx)
                <tr>
                    <td class="mono"><strong>{{ $trx['order_number'] }}</strong></td>
                    <td>{{ $trx['date'] }}</td>
                    <td>{{ $trx['customer_name'] }}</td>
                    <td>{{ $trx['payment_label'] }}</td>
                    <td class="text-right mono">{{ $idr($trx['subtotal']) }}</td>
                    <td class="text-right mono">{{ $idr($trx['shipping_cost']) }}</td>
                    <td class="text-right mono"><strong>{{ $idr($trx['total']) }}</strong></td>
                    <td class="text-center"><span class="badge badge-paid">{{ $trx['status_label'] }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty-row">Belum ada transaksi penjualan terkonfirmasi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-note">
        Dokumen ini digenerate otomatis dari sistem Admin NAPIRIPU ({{ $period['generated_at'] ?? '-' }}). Omset dihitung dari pesanan berstatus terkonfirmasi hingga selesai.
    </div>
</body>
</html>
