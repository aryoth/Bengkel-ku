<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #{{ $invoice->invoice_number }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            color: #000;
            background: #f9fafb;
            padding: 10px;
        }
        .receipt {
            width: 72mm;
            max-width: 100%;
            margin: 0 auto;
            background: #fff;
            padding: 8px 10px;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .bold {
            font-weight: bold;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }
        .line {
            display: flex;
            justify-content: space-between;
            margin: 2px 0;
        }
        .title {
            font-size: 14px;
            font-weight: bold;
        }
        .no-print {
            text-align: center;
            margin-bottom: 10px;
        }
        .btn {
            display: inline-block;
            padding: 6px 12px;
            background: #333;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-size: 11px;
            margin: 0 4px;
            cursor: pointer;
            border: none;
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .receipt {
                width: 100%;
                padding: 0;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button onclick="window.print()" class="btn">🖨️ Cetak Struk</button>
        <a href="{{ route('invoices.print', ['invoice' => $invoice->id]) }}" class="btn" style="background: #ea580c;">Format A4/A5</a>
        <a href="{{ url('/admin/invoices') }}" class="btn" style="background: #6b7280;">Kembali</a>
    </div>

    <div class="receipt">
        <div class="text-center">
            <div class="title">BENGKEL-KU</div>
            <div>Servis Mobil & Sparepart</div>
            <div>Telp: 0812-3456-7890</div>
        </div>

        <div class="divider"></div>

        <div class="line">
            <span>No. Inv:</span>
            <span class="bold">{{ $invoice->invoice_number }}</span>
        </div>
        <div class="line">
            <span>Tanggal:</span>
            <span>{{ $invoice->invoice_date?->format('d/m/Y') }}</span>
        </div>
        <div class="line">
            <span>Plat No:</span>
            <span class="bold">{{ $invoice->workOrder?->vehicle?->license_plate ?? '-' }}</span>
        </div>
        <div class="line">
            <span>Pelanggan:</span>
            <span>{{ $invoice->workOrder?->customer?->name ?? 'Umum' }}</span>
        </div>
        @if($invoice->workOrder?->current_odometer)
            <div class="line">
                <span>Odometer:</span>
                <span>{{ number_format($invoice->workOrder->current_odometer, 0, ',', '.') }} KM</span>
            </div>
        @endif

        <div class="divider"></div>

        <!-- Jasa -->
        @if($invoice->workOrder && $invoice->workOrder->workOrderServices->isNotEmpty())
            <div class="bold" style="margin-bottom: 2px;">-- JASA SERVIS --</div>
            @foreach($invoice->workOrder->workOrderServices as $svc)
                <div class="line">
                    <span style="max-width: 60%;">{{ $svc->service_name }}</span>
                    <span>{{ number_format($svc->price, 0, ',', '.') }}</span>
                </div>
            @endforeach
        @endif

        <!-- Part -->
        @if($invoice->workOrder && $invoice->workOrder->workOrderParts->isNotEmpty())
            <div class="bold" style="margin: 4px 0 2px 0;">-- SPAREPART --</div>
            @foreach($invoice->workOrder->workOrderParts as $part)
                <div>{{ $part->part_name }}</div>
                <div class="line" style="color: #444; padding-left: 8px;">
                    <span>{{ $part->qty }} x {{ number_format($part->selling_price, 0, ',', '.') }}</span>
                    <span>{{ number_format($part->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach
        @endif

        <div class="divider"></div>

        <div class="line">
            <span>Subtotal:</span>
            <span>Rp {{ number_format(($invoice->workOrder?->total_services ?? 0) + ($invoice->workOrder?->total_parts ?? 0), 0, ',', '.') }}</span>
        </div>
        @if(($invoice->workOrder?->discount ?? 0) > 0)
            <div class="line">
                <span>Diskon:</span>
                <span>- Rp {{ number_format($invoice->workOrder->discount, 0, ',', '.') }}</span>
            </div>
        @endif
        <div class="line bold" style="font-size: 13px;">
            <span>TOTAL:</span>
            <span>Rp {{ number_format($invoice->grand_total, 0, ',', '.') }}</span>
        </div>
        <div class="line">
            <span>DIBAYAR:</span>
            <span>Rp {{ number_format($invoice->paid_amount, 0, ',', '.') }}</span>
        </div>
        @php
            $remaining = max(0, $invoice->grand_total - $invoice->paid_amount);
        @endphp
        @if($remaining > 0)
            <div class="line bold">
                <span>SISA TAGIHAN:</span>
                <span>Rp {{ number_format($remaining, 0, ',', '.') }}</span>
            </div>
        @endif

        <div class="divider"></div>

        <div class="text-center" style="margin-top: 6px;">
            <div class="bold">STATUS: {{ strtoupper($invoice->payment_status->getLabel()) }}</div>
            <div style="margin-top: 4px; font-size: 10px;">Garansi servis 1 minggu / 1.000 KM</div>
            <div style="font-size: 10px;">Terima kasih atas kunjungan Anda!</div>
        </div>
    </div>

</body>
</html>
