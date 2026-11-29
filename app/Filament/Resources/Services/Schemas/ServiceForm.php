<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->label('Kode Jasa')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->placeholder('e.g. SVC-001')
                    ->dehydrateStateUsing(fn ($state) => strtoupper(trim((string) $state))),
                TextInput::make('name')
                    ->label('Nama Layanan Jasa')
                    ->required()
                    ->placeholder('e.g. Ganti Oli Mesin & Filter')
                    ->maxLength(255),
                TextInput::make('standard_price')
                    ->label('Tarif Jasa Standar')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('Rp')
                    ->placeholder('50000'),
            ]);
    }
}
