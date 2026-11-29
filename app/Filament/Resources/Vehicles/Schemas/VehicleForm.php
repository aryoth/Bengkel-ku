<?php

namespace App\Filament\Resources\Vehicles\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VehicleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('customer_id')
                    ->label('Pemilik Kendaraan')
                    ->relationship('customer', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required(),
                        TextInput::make('phone')
                            ->label('No. Telepon / WA')
                            ->tel(),
                    ]),
                TextInput::make('license_plate')
                    ->label('Nomor Polisi (Plat)')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->placeholder('e.g. B 1234 ABC')
                    ->dehydrateStateUsing(fn ($state) => strtoupper(trim((string) $state))),
                TextInput::make('brand')
                    ->label('Merk Mobil')
                    ->placeholder('e.g. Toyota, Honda, Mitsubishi')
                    ->maxLength(50),
                TextInput::make('model')
                    ->label('Model / Tipe')
                    ->placeholder('e.g. Avanza 1.3 G, Innova Reborn')
                    ->maxLength(100),
                TextInput::make('year')
                    ->label('Tahun')
                    ->numeric()
                    ->placeholder('e.g. 2019')
                    ->maxLength(4),
                Select::make('transmission')
                    ->label('Transmisi')
                    ->options([
                        'Manual' => 'Manual',
                        'Automatic' => 'Automatic (Matic)',
                    ]),
            ]);
    }
}
