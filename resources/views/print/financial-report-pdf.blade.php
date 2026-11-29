<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan & Pembukuan - Bengkel-Ku ({{ $data['startDate'] }} - {{ $data['endDate'] }})</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            padding: 24px;
            font-size: 12px;
            line-height: 1.5;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: #ffffff;
            padding: 32px 36px;
            border-radius: 10px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        }

        /* Action Bar (Top) */
        .action-bar {
            max-width: 1100px;
            margin: 0 auto 16px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all 0.2s;
        }
        .btn-print {
            background-color: #0284c7;
            color: #ffffff;
        }
        .btn-print:hover {
            background-color: #0369a1;
        }
        .btn-excel {
            background-color: #16a34a;
            color: #ffffff;
        }
        .btn-excel:hover {
            background-color: #15803d;
        }
        .btn-back {
            background-color: #64748b;
            color: #ffffff;
        }
        .btn-back:hover {
            background-color: #475569;
        }

        /* Header */
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 20px;
            border-bottom: 2px solid #e2e8f0;
            margin-bottom: 24px;
        }
        .brand h1 {
            font-size: 24px;
            font-weight: 800;
            color: #ea580c;
            letter-spacing: -0.5px;
        }
        .brand p {
            font-size: 11px;
            color: #64748b;
            margin-top: 3px;
        }
        .report-title-box {
            text-align: right;
        }
        .report-title-box h2 {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .report-meta {
            margin-top: 6px;
            font-size: 11px;
            color: #475569;
        }

        /* 4 KPI Summary Cards */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }
        .kpi-card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px;
            background: #ffffff;
        }
        .kpi-card.blue { border-left: 4px solid #0284c7; background: #f0f9ff; }
        .kpi-card.green { border-left: 4px solid #16a34a; background: #f0fdf4; }
        .kpi-card.purple { border-left: 4px solid #7c3aed; background: #f5f3ff; }
        .kpi-card.amber { border-left: 4px solid #d97706; background: #fffbeb; }

        .kpi-label {
            font-size: 10.5px;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #475569;
        }
        .kpi-value {
            font-size: 18px;
            font-weight: 800;
            margin-top: 6px;
            color: #0f172a;
        }
        .kpi-sub {
            font-size: 10px;
            color: #64748b;
            margin-top: 4px;
        }

        /* Financial Breakdown */
        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .breakdown-box {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px;
            margin-bottom: 24px;
        }
        .breakdown-item {
            font-size: 11px;
        }
        .breakdown-item .label {
            color: #64748b;
            display: block;
            margin-bottom: 3px;
        }
        .breakdown-item .val {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }
        .text-red { color: #dc2626 !important; }
        .text-amber { color: #d97706 !important; }

        /* Tables */
        .table-wrapper {
            margin-bottom: 28px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11.5px;
        }
        th {
            background-color: #f1f5f9;
            color: #334155;
            font-weight: 700;
            text-align: left;
            padding: 10px 12px;
            border-bottom: 1px solid #cbd5e1;
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        td {
            padding: 9px 12px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }
        tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        tfoot td {
            background-color: #e2e8f0 !important;
            font-weight: 800;
            color: #0f172a;
            border-top: 2px solid #cbd5e1;
            padding: 11px 12px;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .badge-status {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 9999px;
            font-size: 9.5px;
            font-weight: 700;
        }
        .status-paid { background: #dcfce7; color: #15803d; }
        .status-partial { background: #fef3c7; color: #b45309; }
        .status-unpaid { background: #fee2e2; color: #b91c1c; }

        /* Signatures */
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 36px;
            padding: 0 40px;
        }
        .signature-box {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            margin-top: 60px;
            border-bottom: 1px solid #334155;
            font-weight: 700;
            padding-bottom: 4px;
        }

        /* Print Media Styles */
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .container {
                box-shadow: none;
                border-radius: 0;
                padding: 10px;
                max-width: 100%;
            }
            .no-print {
                display: none !important;
            }
            @page {
                size: A4 landscape;
                margin: 10mm 12mm;
            }
        }
    </style>
</head>
<body>

    <!-- Floating Action Bar (Hidden when printed) -->
    <div class="action-bar no-print">
        <a href="{{ route('filament.admin.pages.financial-report') }}" class="btn btn-back">
            &larr; Kembali ke Dashboard
        </a>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('financial-report.export.excel', ['startDate' => request('startDate'), 'endDate' => request('endDate')]) }}" class="btn btn-excel">
                📥 Download Excel (.csv)
            </a>
            <button onclick="window.print()" class="btn btn-print">
                🖨️ Cetak / Simpan sebagai PDF (A4)
            </button>
        </div>
    </div>

    <div class="container">
        <!-- Report Header -->
        <div class="report-header">
            <div class="brand">
                <h1>BENGKEL-KU</h1>
                <p>Spesialis Perawatan Kendaraan, Servis Berkala & Penjualan Suku Cadang</p>
                <p>Jl. Raya Otomotif No. 88 | WhatsApp: 0812-3456-7890 | Email: admin@bengkel.com</p>
            </div>
            <div class="report-title-box">
                <h2>Laporan Pembukuan & Keuangan</h2>
                <div class="report-meta">
                    <div><strong>Periode Laporan:</strong> {{ $data['startDate'] }} s/d {{ $data['endDate'] }}</div>
                    <div><strong>Waktu Cetak:</strong> {{ now()->format('d/m/Y H:i') }} WIB</div>
                    <div><strong>Total Transaksi:</strong> {{ $data['invoicesCount'] }} Faktur Tagihan</div>
                </div>
            </div>
        </div>

        <!-- 4 KPI Summary Cards -->
        <div class="kpi-grid">
            <div class="kpi-card blue">
                <div class="kpi-label">Total Omzet (Tagihan)</div>
                <div class="kpi-value">Rp {{ number_format($data['grandTotalRevenue'], 0, ',', '.') }}</div>
                <div class="kpi-sub">Dari {{ $data['invoicesCount'] }} faktur transaksi</div>
            </div>

            <div class="kpi-card green">
                <div class="kpi-label">Arus Kas Masuk (Riil)</div>
                <div class="kpi-value" style="color: #16a34a;">Rp {{ number_format($data['actualCashPayments'], 0, ',', '.') }}</div>
                <div class="kpi-sub">Total tunai & transfer diterima kasir</div>
            </div>

            <div class="kpi-card purple">
                <div class="kpi-label">Estimasi Laba Kotor</div>
                <div class="kpi-value" style="color: #7c3aed;">Rp {{ number_format($data['grossProfit'], 0, ',', '.') }}</div>
                <div class="kpi-sub">Margin laba kotor: <strong>{{ $data['profitMarginPercent'] }}%</strong></div>
            </div>

            <div class="kpi-card amber">
                <div class="kpi-label">Total Piutang Belum Lunas</div>
                <div class="kpi-value" style="{{ $data['totalReceivable'] > 0 ? 'color: #dc2626;' : 'color: #64748b;' }}">
                    Rp {{ number_format($data['totalReceivable'], 0, ',', '.') }}
                </div>
                <div class="kpi-sub">Tagihan invoice belum terbayar</div>
            </div>
        </div>

        <!-- Komposisi Pendapatan & Modal -->
        <div class="section-title">
            <span>⚖️ Rincian Komposisi Pendapatan & Beban Modal</span>
        </div>
        <div class="breakdown-box">
            <div class="breakdown-item">
                <span class="label">Pendapatan Jasa Servis:</span>
                <span class="val">Rp {{ number_format($data['totalServices'], 0, ',', '.') }}</span>
            </div>
            <div class="breakdown-item">
                <span class="label">Penjualan Sparepart (Kotor):</span>
                <span class="val">Rp {{ number_format($data['totalParts'], 0, ',', '.') }}</span>
            </div>
            <div class="breakdown-item">
                <span class="label">Modal Pembelian Part (HPP):</span>
                <span class="val text-red">Rp {{ number_format($data['totalPartsCost'], 0, ',', '.') }}</span>
            </div>
            <div class="breakdown-item">
                <span class="label">Total Diskon Diberikan:</span>
                <span class="val text-amber">Rp {{ number_format($data['totalDiscount'], 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Rincian Tabel Transaksi Invoice -->
        <div class="section-title">
            <span>📋 Daftar Seluruh Transaksi Invoice Periode Ini</span>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 120px;">No. Invoice</th>
                        <th style="width: 80px;">Tanggal</th>
                        <th style="width: 100px;">No. Plat</th>
                        <th>Pelanggan</th>
                        <th class="text-right">Jasa</th>
                        <th class="text-right">Sparepart</th>
                        <th class="text-right">Diskon</th>
                        <th class="text-right">Total Tagihan</th>
                        <th class="text-right">Dibayar</th>
                        <th class="text-right">Sisa (Piutang)</th>
                        <th class="text-center" style="width: 90px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data['invoices'] as $invoice)
                        @php
                            $wo = $invoice->workOrder;
                            $rem = max(0, $invoice->grand_total - $invoice->paid_amount);
                        @endphp
                        <tr>
                            <td style="font-family: monospace; font-weight: 700; color: #0284c7;">
                                {{ $invoice->invoice_number }}
                            </td>
                            <td>{{ $invoice->invoice_date?->format('d/m/Y') }}</td>
                            <td style="font-weight: 700;">{{ $wo?->vehicle?->license_plate ?? '-' }}</td>
                            <td>{{ $wo?->customer?->name ?? 'Pelanggan Umum' }}</td>
                            <td class="text-right">Rp {{ number_format($wo?->total_services ?? 0, 0, ',', '.') }}</td>
                            <td class="text-right">Rp {{ number_format($wo?->total_parts ?? 0, 0, ',', '.') }}</td>
                            <td class="text-right" style="{{ ($wo?->discount ?? 0) > 0 ? 'color: #d97706;' : '' }}">
                                Rp {{ number_format($wo?->discount ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="text-right" style="font-weight: 700;">
                                Rp {{ number_format($invoice->grand_total, 0, ',', '.') }}
                            </td>
                            <td class="text-right" style="color: #16a34a; font-weight: 600;">
                                Rp {{ number_format($invoice->paid_amount, 0, ',', '.') }}
                            </td>
                            <td class="text-right" style="{{ $rem > 0 ? 'color: #dc2626; font-weight: 700;' : 'color: #94a3b8;' }}">
                                Rp {{ number_format($rem, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                @if($invoice->payment_status === \App\Enums\PaymentStatus::Paid)
                                    <span class="badge-status status-paid">Lunas</span>
                                @elseif($invoice->payment_status === \App\Enums\PaymentStatus::Partial)
                                    <span class="badge-status status-partial">Sebagian</span>
                                @else
                                    <span class="badge-status status-unpaid">Belum Bayar</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center" style="padding: 24px; color: #94a3b8;">
                                Tidak ada catatan invoice transaksi pada rentang tanggal yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" style="text-align: right; text-transform: uppercase;">Total Akumulasi:</td>
                        <td class="text-right">Rp {{ number_format($data['totalServices'], 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($data['totalParts'], 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($data['totalDiscount'], 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($data['grandTotalRevenue'], 0, ',', '.') }}</td>
                        <td class="text-right" style="color: #16a34a;">Rp {{ number_format($data['totalPaid'], 0, ',', '.') }}</td>
                        <td class="text-right" style="{{ $data['totalReceivable'] > 0 ? 'color: #dc2626;' : '' }}">
                            Rp {{ number_format($data['totalReceivable'], 0, ',', '.') }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <p>Disiapkan Oleh,</p>
                <div class="signature-line">Kasir / Admin Pembukuan</div>
            </div>
            <div class="signature-box">
                <p>Diketahui & Disetujui Oleh,</p>
                <div class="signature-line">Pemilik Bengkel / Super Admin</div>
            </div>
        </div>
    </div>
</body>
</html>
