<?php

namespace App\Filament\Widgets;

use App\Models\Sparepart;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class LowStockAlert extends TableWidget
{
    protected static ?int $sort = 4;

    protected static ?string $heading = '⚠️ Peringatan Stok Sparepart Menipis';

    protected int|string|array $columnSpan = ['default' => 12, 'lg' => 6];

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => Sparepart::query()
                    ->whereColumn('stock', '<=', 'min_stock')
                    ->orderBy('stock')
            )
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Suku Cadang')
                    ->weight('bold'),
                TextColumn::make('stock')
                    ->label('Sisa Stok')
                    ->badge()
                    ->color('danger')
                    ->sortable(),
                TextColumn::make('min_stock')
                    ->label('Batas Min')
                    ->numeric(),
                TextColumn::make('selling_price')
                    ->label('Harga Jual')
                    ->money('IDR', locale: 'id'),
            ])
            ->recordActions([
                Action::make('edit')
                    ->label('Restock')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn (Sparepart $record): string => route('filament.admin.resources.spareparts.edit', ['record' => $record->id])),
            ])
            ->paginated([5])
            ->emptyStateHeading('Semua Stok Sparepart Aman')
            ->emptyStateDescription('Tidak ada suku cadang yang berada di bawah stok minimum saat ini.');
    }
}
