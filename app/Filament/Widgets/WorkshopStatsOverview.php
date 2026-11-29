<?php

namespace App\Filament\Widgets;

use App\Enums\PaymentStatus;
use App\Enums\WorkOrderStatus;
use App\Models\Invoice;
use App\Models\WorkOrder;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class WorkshopStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $monthlyRevenue = Invoice::whereMonth('invoice_date', now()->month)
            ->whereYear('invoice_date', now()->year)
            ->sum('grand_total');

        $monthlyInvoices = Invoice::with(['workOrder.workOrderParts'])
            ->whereMonth('invoice_date', now()->month)
            ->whereYear('invoice_date', now()->year)
            ->get();

        $grossProfit = 0;
        foreach ($monthlyInvoices as $inv) {
            $wo = $inv->workOrder;
            if (! $wo) {
                continue;
            }
            $servicesRev = (float) $wo->total_services;
            $partsMargin = 0;
            foreach ($wo->workOrderParts as $part) {
                $partsMargin += ((float) $part->selling_price - (float) $part->cost_price) * (int) $part->qty;
            }
            $grossProfit += ($servicesRev + $partsMargin) - (float) $wo->discount;
        }

        $totalReceivable = Invoice::where('payment_status', '!=', PaymentStatus::Paid)
            ->selectRaw('SUM(grand_total - paid_amount) as total')
            ->value('total') ?? 0;

        $todayOrders = WorkOrder::whereDate('created_at', today())->count();
        $inProgressOrders = WorkOrder::whereIn('status', [WorkOrderStatus::InProgress, WorkOrderStatus::WaitingParts])->count();

        return [
            Stat::make('Omzet Bulan Ini', 'Rp '.number_format($monthlyRevenue, 0, ',', '.'))
                ->description('Total faktur terbit periode '.now()->translatedFormat('F Y'))
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Estimasi Laba Kotor', 'Rp '.number_format(max(0, $grossProfit), 0, ',', '.'))
                ->description('Pendapatan jasa + laba sparepart')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary'),

            Stat::make('Total Piutang (Bon)', 'Rp '.number_format($totalReceivable, 0, ',', '.'))
                ->description('Tagihan invoice yang belum lunas')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($totalReceivable > 0 ? 'danger' : 'gray'),

            Stat::make('Mobil Masuk Hari Ini', "{$todayOrders} Unit")
                ->description("{$inProgressOrders} unit sedang dikerjakan di bengkel")
                ->descriptionIcon('heroicon-m-truck')
                ->color('info'),
        ];
    }
}
