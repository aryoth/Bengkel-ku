<x-filament-panels::page>
    @php
        $data = $this->getReportData();
    @endphp

    <style>
        .report-container {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        /* Filter Bar */
        .filter-wrapper {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .filter-inputs {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.75rem;
        }
        .date-input-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(125, 125, 125, 0.05);
            padding: 0.35rem 0.75rem;
            border-radius: 8px;
            border: 1px solid rgba(125, 125, 125, 0.2);
        }
        .date-input-group label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
        }
        .date-input-group input[type="date"] {
            border: none;
            background: transparent;
            font-size: 0.875rem;
            font-weight: 600;
            color: inherit;
            outline: none;
            cursor: pointer;
        }
        .preset-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
        }
        .btn-preset {
            padding: 0.35rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 6px;
            border: 1px solid rgba(125, 125, 125, 0.2);
            background: rgba(125, 125, 125, 0.05);
            color: inherit;
            cursor: pointer;
            transition: all 0.15s ease-in-out;
        }
        .btn-preset:hover {
            background: #ea580c;
            color: #ffffff;
            border-color: #ea580c;
        }

        /* Stat Cards Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1rem;
        }
        .stat-card-box {
            background: var(--card-bg, rgba(255, 255, 255, 0.8));
            border: 1px solid rgba(125, 125, 125, 0.18);
            border-radius: 12px;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .dark .stat-card-box {
            background: rgba(30, 41, 59, 0.7);
        }
        .stat-card-box::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
        }
        .stat-card-box.blue::before { background: #0284c7; }
        .stat-card-box.green::before { background: #16a34a; }
        .stat-card-box.purple::before { background: #7c3aed; }
        .stat-card-box.amber::before { background: #d97706; }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
        }
        .stat-amount {
            font-size: 1.625rem;
            font-weight: 800;
            margin-top: 0.5rem;
            line-height: 1.2;
        }
        .stat-subtitle {
            font-size: 0.75rem;
            margin-top: 0.4rem;
            color: #64748b;
        }

        /* Breakdown Cards */
        .breakdown-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 0.75rem;
            margin-top: 0.5rem;
        }
        .breakdown-card {
            background: rgba(125, 125, 125, 0.05);
            border: 1px solid rgba(125, 125, 125, 0.15);
            border-radius: 8px;
            padding: 0.9rem 1rem;
        }
        .breakdown-card .title {
            font-size: 0.75rem;
            color: #64748b;
            display: block;
            margin-bottom: 0.25rem;
            font-weight: 500;
        }
        .breakdown-card .value {
            font-size: 1.125rem;
            font-weight: 700;
        }

        /* Audit Table */
        .table-container {
            width: 100%;
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid rgba(125, 125, 125, 0.2);
            margin-top: 0.5rem;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.8125rem;
            text-align: left;
        }
        .report-table th {
            background: rgba(125, 125, 125, 0.08);
            padding: 0.75rem 1rem;
            font-weight: 700;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 1px solid rgba(125, 125, 125, 0.2);
        }
        .report-table td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid rgba(125, 125, 125, 0.1);
        }
        .report-table tbody tr:hover {
            background: rgba(125, 125, 125, 0.04);
        }
        .report-table tfoot td {
            background: rgba(125, 125, 125, 0.08);
            font-weight: 800;
            padding: 0.85rem 1rem;
            border-top: 2px solid rgba(125, 125, 125, 0.25);
        }
        .cell-right { text-align: right; }
        .cell-center { text-align: center; }

        .pill-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 700;
        }
        .pill-paid { background: #dcfce7; color: #15803d; }
        .pill-partial { background: #fef3c7; color: #b45309; }
        .pill-unpaid { background: #fee2e2; color: #b91c1c; }
        .dark .pill-paid { background: rgba(22, 163, 74, 0.2); color: #4ade80; }
        .dark .pill-partial { background: rgba(217, 119, 6, 0.2); color: #fbbf24; }
        .dark .pill-unpaid { background: rgba(220, 38, 38, 0.2); color: #f87171; }
    </style>

    <div class="report-container">
        <!-- 1. Filter Rentang Tanggal & Quick Presets -->
        <x-filament::section>
            <x-slot name="heading">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <x-heroicon-o-adjustments-horizontal style="width: 20px; height: 20px; color: #ea580c; display: inline-block;" />
                    <span>Filter Periode & Ekspor Laporan</span>
                </div>
            </x-slot>
            <x-slot name="description">
                Pilih rentang tanggal pembukuan atau gunakan tombol cepat untuk menganalisis keuangan bengkel.
            </x-slot>

            <div class="filter-wrapper">
                <!-- Date pickers -->
                <div class="filter-inputs">
                    <div class="date-input-group">
                        <label>Dari:</label>
                        <input type="date" wire:model.live="startDate" />
                    </div>
                    <div class="date-input-group">
                        <label>Sampai:</label>
                        <input type="date" wire:model.live="endDate" />
                    </div>
                </div>

                <!-- Quick Buttons -->
                <div class="preset-buttons">
                    <button type="button" wire:click="setPeriod('today')" class="btn-preset">Hari Ini</button>
                    <button type="button" wire:click="setPeriod('this_month')" class="btn-preset">Bulan Ini</button>
                    <button type="button" wire:click="setPeriod('last_month')" class="btn-preset">Bulan Lalu</button>
                    <button type="button" wire:click="setPeriod('last_30_days')" class="btn-preset">30 Hari Terakhir</button>
                    <button type="button" wire:click="setPeriod('this_year')" class="btn-preset">Tahun Ini</button>
                </div>

                <!-- Action Export Buttons -->
                <div style="display: flex; gap: 0.5rem;">
                    <a href="{{ route('financial-report.export.excel', ['startDate' => $this->startDate, 'endDate' => $this->endDate]) }}" target="_blank" style="text-decoration: none;">
                        <x-filament::button color="success" icon="heroicon-o-arrow-down-tray" size="sm">
                            Excel (.csv)
                        </x-filament::button>
                    </a>
                    <a href="{{ route('financial-report.export.pdf', ['startDate' => $this->startDate, 'endDate' => $this->endDate]) }}" target="_blank" style="text-decoration: none;">
                        <x-filament::button color="info" icon="heroicon-o-printer" size="sm">
                            Cetak / PDF
                        </x-filament::button>
                    </a>
                </div>
            </div>
        </x-filament::section>

        <!-- 2. 4 Kartu Finansial Utama -->
        <div class="stats-grid">
            <!-- Omzet Faktur -->
            <div class="stat-card-box blue">
                <div class="stat-header">
                    <span>Total Omzet Tagihan</span>
                    <x-heroicon-o-banknotes style="width: 20px; height: 20px; color: #0284c7;" />
                </div>
                <div class="stat-amount" style="color: #0284c7;">
                    Rp {{ number_format($data['grandTotalRevenue'], 0, ',', '.') }}
                </div>
                <div class="stat-subtitle">
                    Akumulasi dari <strong>{{ $data['invoicesCount'] }} faktur</strong> invoice
                </div>
            </div>

            <!-- Arus Kas Masuk Riil -->
            <div class="stat-card-box green">
                <div class="stat-header">
                    <span>Arus Kas Masuk (Riil)</span>
                    <x-heroicon-o-arrow-trending-up style="width: 20px; height: 20px; color: #16a34a;" />
                </div>
                <div class="stat-amount" style="color: #16a34a;">
                    Rp {{ number_format($data['actualCashPayments'], 0, ',', '.') }}
                </div>
                <div class="stat-subtitle">
                    Uang tunai & transfer diterima kasir
                </div>
            </div>

            <!-- Estimasi Laba Kotor -->
            <div class="stat-card-box purple">
                <div class="stat-header">
                    <span>Estimasi Laba Kotor</span>
                    <x-heroicon-o-chart-bar style="width: 20px; height: 20px; color: #7c3aed;" />
                </div>
                <div class="stat-amount" style="color: #7c3aed;">
                    Rp {{ number_format($data['grossProfit'], 0, ',', '.') }}
                </div>
                <div class="stat-subtitle">
                    Margin laba kotor: <strong>{{ $data['profitMarginPercent'] }}%</strong>
                </div>
            </div>

            <!-- Total Piutang Masih Tertahan -->
            <div class="stat-card-box amber">
                <div class="stat-header">
                    <span>Total Piutang Belum Lunas</span>
                    <x-heroicon-o-exclamation-circle style="width: 20px; height: 20px; color: #d97706;" />
                </div>
                <div class="stat-amount" style="{{ $data['totalReceivable'] > 0 ? 'color: #dc2626;' : 'color: #64748b;' }}">
                    Rp {{ number_format($data['totalReceivable'], 0, ',', '.') }}
                </div>
                <div class="stat-subtitle">
                    Sisa saldo tagihan yang belum dibayar
                </div>
            </div>
        </div>

        <!-- 3. Rincian Komposisi Keuangan & Margin -->
        <x-filament::section>
            <x-slot name="heading">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <x-heroicon-o-scale style="width: 20px; height: 20px; color: #7c3aed; display: inline-block;" />
                    <span>Rincian Komposisi Pendapatan & Beban Modal</span>
                </div>
            </x-slot>
            <x-slot name="description">
                Struktur kalkulasi laba: Jasa Servis + (Penjualan Sparepart - Modal Beli HPP) - Diskon = Estimasi Laba Kotor.
            </x-slot>

            <div class="breakdown-grid">
                <div class="breakdown-card">
                    <span class="title">Pendapatan Jasa Servis:</span>
                    <span class="value" style="color: #0284c7;">
                        Rp {{ number_format($data['totalServices'], 0, ',', '.') }}
                    </span>
                </div>
                <div class="breakdown-card">
                    <span class="title">Penjualan Sparepart (Kotor):</span>
                    <span class="value" style="color: #059669;">
                        Rp {{ number_format($data['totalParts'], 0, ',', '.') }}
                    </span>
                </div>
                <div class="breakdown-card">
                    <span class="title">Modal Pembelian Part (HPP):</span>
                    <span class="value" style="color: #dc2626;">
                        Rp {{ number_format($data['totalPartsCost'], 0, ',', '.') }}
                    </span>
                </div>
                <div class="breakdown-card">
                    <span class="title">Total Diskon Diberikan:</span>
                    <span class="value" style="color: #d97706;">
                        Rp {{ number_format($data['totalDiscount'], 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </x-filament::section>

        <!-- 4. Tabel Seluruh Invoice Transaksi -->
        <x-filament::section>
            <x-slot name="heading">
                <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <x-heroicon-o-document-text style="width: 20px; height: 20px; color: #0284c7; display: inline-block;" />
                        <span>Daftar Transaksi Invoice ({{ $data['invoicesCount'] }} Transaksi)</span>
                    </div>
                </div>
            </x-slot>

            <div class="table-container">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>No. Invoice</th>
                            <th>Tanggal</th>
                            <th>No. Plat</th>
                            <th>Pelanggan</th>
                            <th class="cell-right">Jasa</th>
                            <th class="cell-right">Sparepart</th>
                            <th class="cell-right">Diskon</th>
                            <th class="cell-right">Total Tagihan</th>
                            <th class="cell-right">Sudah Dibayar</th>
                            <th class="cell-right">Sisa (Piutang)</th>
                            <th class="cell-center">Status</th>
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
                                    <a href="{{ route('filament.admin.resources.invoices.edit', ['record' => $invoice->id]) }}" style="text-decoration: underline;">
                                        {{ $invoice->invoice_number }}
                                    </a>
                                </td>
                                <td>{{ $invoice->invoice_date?->format('d/m/Y') }}</td>
                                <td style="font-weight: 700;">{{ $wo?->vehicle?->license_plate ?? '-' }}</td>
                                <td>{{ $wo?->customer?->name ?? 'Pelanggan Umum' }}</td>
                                <td class="cell-right">Rp {{ number_format($wo?->total_services ?? 0, 0, ',', '.') }}</td>
                                <td class="cell-right">Rp {{ number_format($wo?->total_parts ?? 0, 0, ',', '.') }}</td>
                                <td class="cell-right" style="{{ ($wo?->discount ?? 0) > 0 ? 'color: #d97706;' : '' }}">
                                    Rp {{ number_format($wo?->discount ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="cell-right" style="font-weight: 700;">
                                    Rp {{ number_format($invoice->grand_total, 0, ',', '.') }}
                                </td>
                                <td class="cell-right" style="color: #16a34a; font-weight: 600;">
                                    Rp {{ number_format($invoice->paid_amount, 0, ',', '.') }}
                                </td>
                                <td class="cell-right" style="{{ $rem > 0 ? 'color: #dc2626; font-weight: 700;' : 'color: #94a3b8;' }}">
                                    Rp {{ number_format($rem, 0, ',', '.') }}
                                </td>
                                <td class="cell-center">
                                    @if($invoice->payment_status === \App\Enums\PaymentStatus::Paid)
                                        <span class="pill-badge pill-paid">Lunas</span>
                                    @elseif($invoice->payment_status === \App\Enums\PaymentStatus::Partial)
                                        <span class="pill-badge pill-partial">Sebagian</span>
                                    @else
                                        <span class="pill-badge pill-unpaid">Belum Bayar</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="cell-center" style="padding: 2.5rem; color: #94a3b8;">
                                    Tidak ada data transaksi invoice pada rentang tanggal yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" style="text-align: right; text-transform: uppercase;">Total Akumulasi:</td>
                            <td class="cell-right">Rp {{ number_format($data['totalServices'], 0, ',', '.') }}</td>
                            <td class="cell-right">Rp {{ number_format($data['totalParts'], 0, ',', '.') }}</td>
                            <td class="cell-right">Rp {{ number_format($data['totalDiscount'], 0, ',', '.') }}</td>
                            <td class="cell-right">Rp {{ number_format($data['grandTotalRevenue'], 0, ',', '.') }}</td>
                            <td class="cell-right" style="color: #16a34a;">Rp {{ number_format($data['totalPaid'], 0, ',', '.') }}</td>
                            <td class="cell-right" style="{{ $data['totalReceivable'] > 0 ? 'color: #dc2626;' : '' }}">
                                Rp {{ number_format($data['totalReceivable'], 0, ',', '.') }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
