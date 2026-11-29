<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Carbon;

class FinancialReportService
{
    /**
     * Get aggregated bookkeeping & financial data for a given date range.
     *
     * @return array<string, mixed>
     */
    public function getReportData(?string $startDate = null, ?string $endDate = null): array
    {
        $start = $startDate ? Carbon::parse($startDate)->startOfDay() : now()->startOfMonth()->startOfDay();
        $end = $endDate ? Carbon::parse($endDate)->endOfDay() : now()->endOfDay();

        $invoices = Invoice::with([
            'workOrder.customer',
            'workOrder.vehicle',
            'workOrder.workOrderServices',
            'workOrder.workOrderParts',
            'payments',
        ])
            ->whereDate('invoice_date', '>=', $start->toDateString())
            ->whereDate('invoice_date', '<=', $end->toDateString())
            ->latest('invoice_date')
            ->get();

        $totalServices = 0;
        $totalParts = 0;
        $totalPartsCost = 0;
        $totalDiscount = 0;
        $grandTotalRevenue = 0;
        $totalPaid = 0;

        foreach ($invoices as $inv) {
            $wo = $inv->workOrder;
            if ($wo) {
                $totalServices += (float) $wo->total_services;
                $totalParts += (float) $wo->total_parts;
                $totalDiscount += (float) $wo->discount;

                foreach ($wo->workOrderParts as $part) {
                    $totalPartsCost += ((float) $part->cost_price) * ((int) $part->qty);
                }
            }
            $grandTotalRevenue += (float) $inv->grand_total;
            $totalPaid += (float) $inv->paid_amount;
        }

        $grossProfit = ($totalServices + ($totalParts - $totalPartsCost)) - $totalDiscount;
        $totalReceivable = max(0, $grandTotalRevenue - $totalPaid);

        $actualCashPayments = Payment::whereDate('payment_date', '>=', $start->toDateString())
            ->whereDate('payment_date', '<=', $end->toDateString())
            ->sum('amount');

        $profitMarginPercent = $grandTotalRevenue > 0
            ? round(($grossProfit / $grandTotalRevenue) * 100, 1)
            : 0;

        return [
            'startDate' => $start->format('d/m/Y'),
            'endDate' => $end->format('d/m/Y'),
            'startDateRaw' => $start->format('Y-m-d'),
            'endDateRaw' => $end->format('Y-m-d'),
            'totalServices' => $totalServices,
            'totalParts' => $totalParts,
            'totalPartsCost' => $totalPartsCost,
            'totalDiscount' => $totalDiscount,
            'grandTotalRevenue' => $grandTotalRevenue,
            'grossProfit' => max(0, $grossProfit),
            'profitMarginPercent' => $profitMarginPercent,
            'totalPaid' => $totalPaid,
            'totalReceivable' => $totalReceivable,
            'actualCashPayments' => (float) $actualCashPayments,
            'invoices' => $invoices,
            'invoicesCount' => $invoices->count(),
        ];
    }
}
