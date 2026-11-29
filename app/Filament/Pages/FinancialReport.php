<?php

namespace App\Filament\Pages;

use App\Services\FinancialReportService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class FinancialReport extends Page
{
    protected string $view = 'filament.pages.financial-report';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static UnitEnum|string|null $navigationGroup = 'Laporan & Pembukuan';

    protected static ?string $navigationLabel = 'Laporan Pembukuan';

    protected static ?string $title = 'Laporan Pembukuan & Keuangan';

    protected static ?int $navigationSort = 1;

    public ?string $startDate = null;

    public ?string $endDate = null;

    public function mount(): void
    {
        $this->startDate = now()->startOfMonth()->format('Y-m-d');
        $this->endDate = now()->format('Y-m-d');
    }

    /**
     * Top header actions for direct export/print.
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('export_excel')
                ->label('Download Excel (.csv)')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('success')
                ->url(fn (): string => route('financial-report.export.excel', [
                    'startDate' => $this->startDate,
                    'endDate' => $this->endDate,
                ]))
                ->openUrlInNewTab(),

            Action::make('export_pdf')
                ->label('Cetak / Download PDF')
                ->icon(Heroicon::OutlinedPrinter)
                ->color('info')
                ->url(fn (): string => route('financial-report.export.pdf', [
                    'startDate' => $this->startDate,
                    'endDate' => $this->endDate,
                ]))
                ->openUrlInNewTab(),
        ];
    }

    /**
     * Quick period filters.
     */
    public function setPeriod(string $period): void
    {
        switch ($period) {
            case 'today':
                $this->startDate = now()->format('Y-m-d');
                $this->endDate = now()->format('Y-m-d');
                break;
            case 'this_month':
                $this->startDate = now()->startOfMonth()->format('Y-m-d');
                $this->endDate = now()->format('Y-m-d');
                break;
            case 'last_month':
                $this->startDate = now()->subMonth()->startOfMonth()->format('Y-m-d');
                $this->endDate = now()->subMonth()->endOfMonth()->format('Y-m-d');
                break;
            case 'last_30_days':
                $this->startDate = now()->subDays(30)->format('Y-m-d');
                $this->endDate = now()->format('Y-m-d');
                break;
            case 'this_year':
                $this->startDate = now()->startOfYear()->format('Y-m-d');
                $this->endDate = now()->format('Y-m-d');
                break;
        }
    }

    /**
     * Get computed financial report data using the service.
     *
     * @return array<string, mixed>
     */
    public function getReportData(): array
    {
        return app(FinancialReportService::class)->getReportData($this->startDate, $this->endDate);
    }
}
