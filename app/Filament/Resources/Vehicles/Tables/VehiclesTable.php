<?php

namespace App\Filament\Resources\Vehicles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class VehiclesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('license_plate')
                    ->label('Plat Nomor')
                    ->badge()
                    ->color('warning')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer.name')
                    ->label('Pemilik')
                    ->searchable()
                    ->sortable()
                    ->url(fn ($record) => $record->customer ? route('filament.admin.resources.customers.edit', ['record' => $record->customer_id]) : null),
                TextColumn::make('brand')
                    ->label('Merk')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('model')
                    ->label('Model / Tipe')
                    ->searchable(),
                TextColumn::make('year')
                    ->label('Tahun')
                    ->sortable(),
                TextColumn::make('transmission')
                    ->label('Transmisi')
                    ->badge()
                    ->color('gray'),
            ])
            ->filters([
                SelectFilter::make('transmission')
                    ->label('Transmisi')
                    ->options([
                        'Manual' => 'Manual',
                        'Automatic' => 'Automatic',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
