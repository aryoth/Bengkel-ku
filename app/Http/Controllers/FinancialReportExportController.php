<?php

namespace App\Http\Controllers;

use App\Services\FinancialReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinancialReportExportController extends Controller
{
    /**
     * Export the financial report as a formatted Excel-compatible CSV with UTF-8 BOM.
     */
    public function excel(Request $request, FinancialReportService $service): StreamedResponse
    {
        $startDate = $request->query('startDate');
        $endDate = $request->query('endDate');
        $data = $service->getReportData($startDate, $endDate);

        $filename = 'Laporan_Keuangan_Bengkel_Ku_'.str_replace('/', '-', $data['startDate']).'_sd_'.str_replace('/', '-', $data['endDate']).'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($data) {
            $handle = fopen('php://output', 'w');

            // Write UTF-8 BOM so Microsoft Excel automatically recognizes UTF-8 formatting
            fwrite($handle, "\xEF\xBB\xBF");

            // Header Section
            fputcsv($handle, ['BENGKEL-KU - LAPORAN PEMBUKUAN & KEUANGAN']);
            fputcsv($handle, ['Periode Laporan:', $data['startDate'].' s/d '.$data['endDate']]);
            fputcsv($handle, ['Tanggal Cetak:', now()->format('d/m/Y H:i:s')]);
            fputcsv($handle, ['Total Transaksi:', $data['invoicesCount'].' Invoice']);
            fputcsv($handle, []);

            // 1. Ringkasan Finansial Eksekutif
            fputcsv($handle, ['=== RINGKASAN FINANSIAL EKSEKUTIF ===']);
            fputcsv($handle, ['Indikator Keuangan', 'Nilai (Rp)', 'Keterangan']);
            fputcsv($handle, ['Total Nilai Tagihan (Omzet)', $data['grandTotalRevenue'], 'Total faktur terbit periode ini']);
            fputcsv($handle, ['Arus Kas Masuk (Riil)', $data['actualCashPayments'], 'Uang riil tunai/transfer diterima kasir']);
            fputcsv($handle, ['Estimasi Laba Kotor', $data['grossProfit'], "Margin laba kotor: {$data['profitMarginPercent']}%"]);
            fputcsv($handle, ['Total Piutang Belum Lunas', $data['totalReceivable'], 'Sisa tagihan yang belum dibayar pelanggan']);
            fputcsv($handle, []);

            // 2. Komposisi Pendapatan & Beban Modal
            fputcsv($handle, ['=== RINCIAN KOMPOSISI PENDAPATAN & MODAL ===']);
            fputcsv($handle, ['Komponen', 'Nominal (Rp)', 'Catatan']);
            fputcsv($handle, ['Pendapatan Jasa Servis', $data['totalServices'], 'Akumulasi seluruh pengerjaan jasa']);
            fputcsv($handle, ['Penjualan Sparepart (Kotor)', $data['totalParts'], 'Nilai jual suku cadang ke pelanggan']);
            fputcsv($handle, ['Modal Beli Sparepart (HPP)', $data['totalPartsCost'], 'Harga pokok pembelian suku cadang']);
            fputcsv($handle, ['Total Diskon Diberikan', $data['totalDiscount'], 'Potongan harga promo/khusus']);
            fputcsv($handle, []);

            // 3. Rincian Seluruh Transaksi Invoice
            fputcsv($handle, ['=== DAFTAR TRANSAKSI INVOICE ===']);
            fputcsv($handle, [
                'No. Invoice',
                'Tanggal',
                'Plat Nomor',
                'Pelanggan',
                'Total Jasa (Rp)',
                'Total Sparepart (Rp)',
                'Diskon (Rp)',
                'Total Tagihan (Rp)',
                'Jumlah Dibayar (Rp)',
                'Sisa Piutang (Rp)',
                'Status Pembayaran',
            ]);

            foreach ($data['invoices'] as $inv) {
                $wo = $inv->workOrder;
                $rem = max(0, $inv->grand_total - $inv->paid_amount);

                fputcsv($handle, [
                    $inv->invoice_number,
                    $inv->invoice_date?->format('d/m/Y') ?? '-',
                    $wo?->vehicle?->license_plate ?? '-',
                    $wo?->customer?->name ?? 'Pelanggan Umum',
                    (float) ($wo?->total_services ?? 0),
                    (float) ($wo?->total_parts ?? 0),
                    (float) ($wo?->discount ?? 0),
                    (float) $inv->grand_total,
                    (float) $inv->paid_amount,
                    (float) $rem,
                    $inv->payment_status?->getLabel() ?? '-',
                ]);
            }

            fputcsv($handle, []);
            // Summary Totals
            fputcsv($handle, [
                'TOTAL KESELURUHAN',
                '',
                '',
                '',
                $data['totalServices'],
                $data['totalParts'],
                $data['totalDiscount'],
                $data['grandTotalRevenue'],
                $data['totalPaid'],
                $data['totalReceivable'],
                '',
            ]);

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Render the official printable PDF / A4 report page.
     */
    public function pdf(Request $request, FinancialReportService $service): View
    {
        $startDate = $request->query('startDate');
        $endDate = $request->query('endDate');
        $data = $service->getReportData($startDate, $endDate);

        return view('print.financial-report-pdf', compact('data'));
    }
}
