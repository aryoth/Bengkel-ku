<?php

namespace App\Filament\Resources\Customers\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VehiclesRelationManager extends RelationManager
{
    protected static string $relationship = 'vehicles';

    protected static ?string $title = 'Daftar Kendaraan Milik Pelanggan';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('license_plate')
                    ->label('Plat Nomor Kendaraan')
                    ->required()
                    ->maxLength(15)
                    ->placeholder('e.g. B 1234 ABC')
                    ->dehydrateStateUsing(fn ($state) => strtoupper(trim((string) $state))),
                TextInput::make('brand')
                    ->label('Merk')
                    ->placeholder('e.g. Toyota, Honda, Suzuki')
                    ->maxLength(50),
                TextInput::make('model')
                    ->label('Tipe / Model')
                    ->placeholder('e.g. Avanza 1.3 G, Brio Satya')
                    ->maxLength(100),
                TextInput::make('year')
                    ->label('Tahun Pembuatan')
                    ->numeric()
                    ->placeholder('e.g. 2018')
                    ->maxLength(4),
                Select::make('transmission')
                    ->label('Transmisi')
                    ->options([
                        'Manual' => 'Manual',
                        'Automatic' => 'Automatic (Matic)',
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('license_plate')
            ->columns([
                TextColumn::make('license_plate')
                    ->label('Plat Nomor')
                    ->badge()
                    ->color('warning')
                    ->searchable()
                    ->sortable(),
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
                    ->label('Transmisi'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Kendaraan'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
