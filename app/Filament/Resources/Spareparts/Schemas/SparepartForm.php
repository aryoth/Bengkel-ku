<?php

namespace App\Filament\Resources\Spareparts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SparepartForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('part_number')
                    ->label('Nomor Part / SKU')
                    ->placeholder('e.g. PRT-10023')
                    ->unique(ignoreRecord: true)
                    ->maxLength(50),
                TextInput::make('name')
                    ->label('Nama Suku Cadang')
                    ->required()
                    ->placeholder('e.g. Oli Shell Helix HX7 10W-40 4L')
                    ->maxLength(255),
                Select::make('unit')
                    ->label('Satuan')
                    ->required()
                    ->default('pcs')
                    ->options([
                        'pcs' => 'Pcs / Buah',
                        'botol' => 'Botol / Kaleng',
                        'liter' => 'Liter',
                        'set' => 'Set',
                        'dus' => 'Dus / Box',
                    ]),
                TextInput::make('stock')
                    ->label('Stok Saat Ini')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('min_stock')
                    ->label('Batas Stok Minimum')
                    ->required()
                    ->numeric()
                    ->default(5)
                    ->helperText('Peringatan stok menipis akan aktif bila stok kurang dari atau sama dengan angka ini.'),
                TextInput::make('cost_price')
                    ->label('Harga Modal / Beli')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('Rp'),
                TextInput::make('selling_price')
                    ->label('Harga Jual Standar')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('Rp'),
            ]);
    }
}
