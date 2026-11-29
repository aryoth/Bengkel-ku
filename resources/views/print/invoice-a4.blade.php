<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $invoice->invoice_number }} - Bengkel-Ku</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
            padding: 20px;
            font-size: 13px;
            line-height: 1.5;
        }
        .invoice-card {
            background: #ffffff;
            max-width: 800px;
            margin: 0 auto;
            padding: 35px 40px;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .brand h1 {
            font-size: 24px;
            font-weight: 800;
            color: #ea580c;
            letter-spacing: -0.5px;
        }
        .brand p {
            color: #6b7280;
            font-size: 12px;
            margin-top: 2px;
        }
        .invoice-title {
            text-align: right;
        }
        .invoice-title h2 {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 5px;
        }
        .badge-paid {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #86efac;
        }
        .badge-partial {
            background-color: #fef9c3;
            color: #a16207;
            border: 1px solid #fde047;
        }
        .badge-unpaid {
            background-color: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fca5a5;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }
        .info-box {
            background: #f9fafb;
            padding: 12px 16px;
            border-radius: 6px;
            border: 1px solid #f3f4f6;
        }
        .info-box h3 {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #9ca3af;
            margin-bottom: 6px;
        }
        .info-box p {
            margin: 2px 0;
            font-size: 12.5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #f3f4f6;
            color: #374151;
            font-weight: 600;
            text-align: left;
            padding: 8px 12px;
            font-size: 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        td {
            padding: 8px 12px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 12px;
        }
        .text-right {
            text-align: right;
        }
        .summary-container {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 25px;
        }
        .summary-table {
            width: 320px;
        }
        .summary-table td {
            padding: 5px 8px;
            border: none;
        }
        .summary-table .grand-total {
            font-size: 15px;
            font-weight: 800;
            color: #111827;
            border-top: 2px solid #e5e7eb;
            border-bottom: 2px solid #e5e7eb;
        }
        .notes-and-terms {
            border-top: 1px dashed #d1d5db;
            padding-top: 15px;
            margin-bottom: 30px;
            font-size: 11.5px;
            color: #4b5563;
        }
        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding: 0 30px;
        }
        .sign-box {
            text-align: center;
            width: 180px;
        }
        .sign-line {
            border-bottom: 1px solid #9ca3af;
            height: 60px;
            margin-bottom: 6px;
        }
        .top-action-bar {
            max-width: 800px;
            margin: 0 auto 15px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: none;
        }
        .btn-primary {
            background-color: #ea580c;
            color: #ffffff;
        }
        .btn-secondary {
            background-color: #ffffff;
            color: #374151;
            border: 1px solid #d1d5db;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .invoice-card {
                box-shadow: none;
                padding: 10px 0;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="top-action-bar no-print">
        <a href="{{ url('/admin/invoices') }}" class="btn btn-secondary">
            ← Kembali ke Dashboard
        </a>
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('invoices.print', ['invoice' => $invoice->id, 'format' => 'thermal']) }}" class="btn btn-secondary">
                🖨️ Format Struk Kasir (Thermal)
            </a>
            <button onclick="window.print()" class="btn btn-primary">
                🖨️ Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <div class="invoice-card">
        <!-- Header -->
        <div class="header">
            <div class="brand">
                <h1>BENGKEL-KU</h1>
                <p>Spesialis Servis Mobil & Suku Cadang Terpercaya</p>
                <p>Jl. Otomotif Raya No. 88 | Telp/WA: 0812-3456-7890</p>
            </div>
            <div class="invoice-title">
                <h2>INVOICE TAGIHAN</h2>
                <p style="font-weight: 600; color: #4b5563; font-size: 13px;">#{{ $invoice->invoice_number }}</p>
                @php
                    $status = $invoice->payment_status;
                    $statusClass = match($status) {
                        \App\Enums\PaymentStatus::Paid => 'badge-paid',
                        \App\Enums\PaymentStatus::Partial => 'badge-partial',
                        default => 'badge-unpaid',
                    };
                @endphp
                <span class="badge {{ $statusClass }}">{{ $invoice->payment_status->getLabel() }}</span>
            </div>
        </div>

        <!-- Info Kendaraan & Pelanggan -->
        <div class="info-grid">
            <div class="info-box">
                <h3>Informasi Pelanggan</h3>
                <p><strong>Nama:</strong> {{ $invoice->workOrder?->customer?->name ?? 'Pelanggan Umum' }}</p>
                <p><strong>No. Telp / WA:</strong> {{ $invoice->workOrder?->customer?->phone ?? '-' }}</p>
                <p><strong>Alamat:</strong> {{ $invoice->workOrder?->customer?->address ?? '-' }}</p>
            </div>
            <div class="info-box">
                <h3>Informasi Kendaraan & Faktur</h3>
                <p><strong>Plat Nomor:</strong> <span style="font-weight: 700; color: #ea580c;">{{ $invoice->workOrder?->vehicle?->license_plate ?? '-' }}</span></p>
                <p><strong>Kendaraan:</strong> {{ $invoice->workOrder?->vehicle?->brand ?? '' }} {{ $invoice->workOrder?->vehicle?->model ?? '' }} ({{ $invoice->workOrder?->vehicle?->transmission ?? '-' }})</p>
                <p><strong>Odometer Masuk:</strong> {{ $invoice->workOrder?->current_odometer ? number_format($invoice->workOrder->current_odometer, 0, ',', '.') . ' KM' : '-' }}</p>
                <p><strong>Tanggal Servis:</strong> {{ $invoice->invoice_date?->format('d/m/Y') }} (WO: {{ $invoice->workOrder?->order_number ?? '-' }})</p>
            </div>
        </div>

        <!-- Tabel Jasa Servis -->
        @if($invoice->workOrder && $invoice->workOrder->workOrderServices->isNotEmpty())
            <h4 style="font-size: 13px; font-weight: 700; margin-bottom: 8px; color: #374151;">Rincian Pengerjaan Jasa</h4>
            <table>
                <thead>
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Uraian Jasa Servis</th>
                        <th class="text-right" style="width: 140px;">Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->workOrder->workOrderServices as $index => $svc)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $svc->service_name }}</td>
                            <td class="text-right">Rp {{ number_format($svc->price, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <!-- Tabel Suku Cadang -->
        @if($invoice->workOrder && $invoice->workOrder->workOrderParts->isNotEmpty())
            <h4 style="font-size: 13px; font-weight: 700; margin-bottom: 8px; color: #374151;">Rincian Suku Cadang (Sparepart)</h4>
            <table>
                <thead>
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Nama Suku Cadang</th>
                        <th class="text-right" style="width: 80px;">Qty</th>
                        <th class="text-right" style="width: 120px;">Harga Satuan</th>
                        <th class="text-right" style="width: 140px;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->workOrder->workOrderParts as $index => $part)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $part->part_name }}</td>
                            <td class="text-right">{{ $part->qty }}</td>
                            <td class="text-right">Rp {{ number_format($part->selling_price, 0, ',', '.') }}</td>
                            <td class="text-right">Rp {{ number_format($part->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <!-- Ringkasan Perhitungan Biaya -->
        <div class="summary-container">
            <table class="summary-table">
                <tr>
                    <td>Total Biaya Jasa</td>
                    <td class="text-right">Rp {{ number_format($invoice->workOrder?->total_services ?? 0, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Total Sparepart</td>
                    <td class="text-right">Rp {{ number_format($invoice->workOrder?->total_parts ?? 0, 0, ',', '.') }}</td>
                </tr>
                @if(($invoice->workOrder?->discount ?? 0) > 0)
                    <tr>
                        <td style="color: #ea580c;">Potongan Diskon</td>
                        <td class="text-right" style="color: #ea580c;">- Rp {{ number_format($invoice->workOrder->discount, 0, ',', '.') }}</td>
                    </tr>
                @endif
                <tr class="grand-total">
                    <td>Grand Total Tagihan</td>
                    <td class="text-right">Rp {{ number_format($invoice->grand_total, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Jumlah Sudah Dibayar</td>
                    <td class="text-right" style="color: #15803d; font-weight: 600;">Rp {{ number_format($invoice->paid_amount, 0, ',', '.') }}</td>
                </tr>
                @php
                    $remaining = max(0, $invoice->grand_total - $invoice->paid_amount);
                @endphp
                @if($remaining > 0)
                    <tr style="font-weight: 700; color: #b91c1c;">
                        <td>Sisa Tagihan (Piutang)</td>
                        <td class="text-right">Rp {{ number_format($remaining, 0, ',', '.') }}</td>
                    </tr>
                @endif
            </table>
        </div>

        <!-- Riwayat Pembayaran -->
        @if($invoice->payments->isNotEmpty())
            <h4 style="font-size: 12px; font-weight: 700; margin-bottom: 6px; color: #4b5563;">Riwayat Pembayaran Kasir</h4>
            <table style="margin-bottom: 15px;">
                <thead>
                    <tr>
                        <th>Tgl Pembayaran</th>
                        <th>Metode</th>
                        <th>No. Referensi / Keterangan</th>
                        <th class="text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->payments as $pmt)
                        <tr>
                            <td>{{ $pmt->payment_date->format('d/m/Y') }}</td>
                            <td><span style="font-weight: 600;">{{ $pmt->method->getLabel() }}</span></td>
                            <td>{{ $pmt->reference_number ?? '-' }}</td>
                            <td class="text-right" style="color: #15803d; font-weight: 600;">Rp {{ number_format($pmt->amount, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <!-- Klausul Garansi -->
        <div class="notes-and-terms">
            <p><strong>Ketentuan Garansi & Pembayaran:</strong></p>
            <p>1. Garansi servis berlaku selama <strong>1 (satu) minggu atau 1.000 KM</strong> (mana yang tercapai lebih dulu) terhitung sejak tanggal faktur.</p>
            <p>2. Garansi tidak berlaku untuk kerusakan akibat kelalaian pemakaian, kecelakaan, atau pembongkaran di luar bengkel kami.</p>
            <p>3. Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan kecuali ada perjanjian sebelumnya.</p>
        </div>

        <!-- Tanda Tangan -->
        <div class="signatures">
            <div class="sign-box">
                <p>Pelanggan,</p>
                <div class="sign-line"></div>
                <p>{{ $invoice->workOrder?->customer?->name ?? '( ........................ )' }}</p>
            </div>
            <div class="sign-box">
                <p>Hormat Kami / Kasir,</p>
                <div class="sign-line"></div>
                <p><strong>BENGKEL-KU</strong></p>
            </div>
        </div>
    </div>

</body>
</html>
