<?php

namespace App\Filament\Widgets;

use App\Enums\WorkOrderStatus;
use App\Models\WorkOrder;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class ActiveWorkOrders extends TableWidget
{
    protected static ?int $sort = 3;

    protected static ?string $heading = 'Mobil Sedang Dikerjakan di Bengkel';

    protected int|string|array $columnSpan = ['default' => 12, 'lg' => 6];

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => WorkOrder::query()
                    ->whereIn('status', [WorkOrderStatus::Draft, WorkOrderStatus::InProgress, WorkOrderStatus::WaitingParts])
                    ->latest()
            )
            ->columns([
                TextColumn::make('order_number')
                    ->label('No. WO')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('vehicle.license_plate')
                    ->label('Plat Nomor')
                    ->badge()
                    ->color('warning'),
                TextColumn::make('customer.name')
                    ->label('Pelanggan'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),
                TextColumn::make('grand_total')
                    ->label('Estimasi Biaya')
                    ->money('IDR', locale: 'id')
                    ->weight('bold'),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('Buka')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (WorkOrder $record): string => route('filament.admin.resources.work-orders.edit', ['record' => $record->id])),
            ])
            ->paginated([5]);
    }
}
