<?php

namespace App\Filament\Resources\WorkOrders\Schemas;

use App\Enums\WorkOrderStatus;
use App\Models\Service;
use App\Models\Sparepart;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class WorkOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Informasi Kendaraan & Pelanggan')
                    ->description('Pilih kendaraan untuk mengisi data pemilik secara otomatis')
                    ->icon('heroicon-o-truck')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('order_number')
                                    ->label('Nomor Order (WO)')
                                    ->default(fn (): string => 'WO-'.date('ym').'-'.str_pad((string) (WorkOrder::whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->count() + 1), 4, '0', STR_PAD_LEFT))
                                    ->readOnly()
                                    ->dehydrated()
                                    ->required(),
                                Select::make('vehicle_id')
                                    ->label('Plat Nomor Kendaraan')
                                    ->relationship('vehicle')
                                    ->getOptionLabelFromRecordUsing(fn (Vehicle $record): string => "{$record->license_plate} - {$record->brand} {$record->model} (".($record->customer?->name ?? '-').')')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function (?int $state, Set $set): void {
                                        if ($state && $vehicle = Vehicle::find($state)) {
                                            $set('customer_id', $vehicle->customer_id);
                                        }
                                    }),
                                Select::make('customer_id')
                                    ->label('Pemilik Kendaraan')
                                    ->relationship('customer', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                            ]),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('current_odometer')
                                    ->label('Kilometer Saat Masuk (KM)')
                                    ->numeric()
                                    ->suffix('KM')
                                    ->placeholder('e.g. 50000'),
                                Select::make('status')
                                    ->label('Status Servis')
                                    ->options(WorkOrderStatus::class)
                                    ->default(WorkOrderStatus::Draft)
                                    ->required(),
                            ]),
                        Textarea::make('complaint_notes')
                            ->label('Keluhan / Catatan Permintaan Servis')
                            ->placeholder('Contoh: Rem bunyi saat mengerem, ganti oli mesin dan tune up')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Pengerjaan Jasa Servis')
                    ->description('Daftar layanan jasa perbaikan atau perawatan mobil')
                    ->icon('heroicon-o-wrench-screwdriver')
                    ->schema([
                        Repeater::make('workOrderServices')
                            ->relationship('workOrderServices')
                            ->label('Item Layanan Jasa')
                            ->addActionLabel('+ Tambah Pengerjaan Jasa')
                            ->schema([
                                Select::make('service_id')
                                    ->label('Pilih Layanan Standar')
                                    ->relationship('service', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->columnSpan(['default' => 12, 'md' => 5])
                                    ->afterStateUpdated(function (?int $state, Set $set, Get $get): void {
                                        if ($state && $service = Service::find($state)) {
                                            $set('service_name', $service->name);
                                            $set('price', (float) $service->standard_price);
                                            self::updateTotals($get, $set);
                                        }
                                    }),
                                TextInput::make('service_name')
                                    ->label('Uraian Pengerjaan')
                                    ->placeholder('Nama pengerjaan')
                                    ->columnSpan(['default' => 12, 'md' => 4])
                                    ->required(),
                                TextInput::make('price')
                                    ->label('Biaya Jasa')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->required()
                                    ->default(0)
                                    ->columnSpan(['default' => 12, 'md' => 3])
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set)),
                            ])
                            ->columns(12)
                            ->defaultItems(0)
                            ->live()
                            ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set)),
                    ])
                    ->columnSpanFull(),

                Section::make('Suku Cadang (Sparepart) yang Digunakan')
                    ->description('Suku cadang yang terpakai akan memotong stok secara otomatis')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->schema([
                        Repeater::make('workOrderParts')
                            ->relationship('workOrderParts')
                            ->label('Item Suku Cadang')
                            ->addActionLabel('+ Tambah Suku Cadang')
                            ->schema([
                                Select::make('sparepart_id')
                                    ->label('Pilih Suku Cadang')
                                    ->relationship('sparepart')
                                    ->getOptionLabelFromRecordUsing(fn (Sparepart $record): string => "{$record->name} (Stok: {$record->stock} {$record->unit}) - Rp ".number_format($record->selling_price, 0, ',', '.'))
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live()
                                    ->columnSpan(['default' => 12, 'md' => 5])
                                    ->afterStateUpdated(function (?int $state, Set $set, Get $get): void {
                                        if ($state && $part = Sparepart::find($state)) {
                                            $set('part_name', $part->name);
                                            $set('cost_price', (float) $part->cost_price);
                                            $set('selling_price', (float) $part->selling_price);
                                            $qty = (int) ($get('qty') ?: 1);
                                            $set('qty', $qty);
                                            $subtotal = $qty * (float) $part->selling_price;
                                            $set('subtotal', $subtotal);
                                            self::updateTotals($get, $set);
                                        }
                                    }),
                                TextInput::make('qty')
                                    ->label('Jumlah (Qty)')
                                    ->numeric()
                                    ->default(1)
                                    ->minValue(1)
                                    ->required()
                                    ->columnSpan(['default' => 6, 'md' => 2])
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (?int $state, Set $set, Get $get): void {
                                        $qty = (int) ($state ?: 1);
                                        $sellingPrice = (float) ($get('selling_price') ?? 0);
                                        $set('subtotal', $qty * $sellingPrice);
                                        self::updateTotals($get, $set);
                                    }),
                                TextInput::make('selling_price')
                                    ->label('Harga Satuan')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->required()
                                    ->columnSpan(['default' => 6, 'md' => 2])
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (?float $state, Set $set, Get $get): void {
                                        $qty = (int) ($get('qty') ?: 1);
                                        $sellingPrice = (float) ($state ?? 0);
                                        $set('subtotal', $qty * $sellingPrice);
                                        self::updateTotals($get, $set);
                                    }),
                                TextInput::make('subtotal')
                                    ->label('Subtotal')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->readOnly()
                                    ->columnSpan(['default' => 12, 'md' => 3])
                                    ->dehydrated(),
                                Hidden::make('part_name')
                                    ->dehydrated(),
                                Hidden::make('cost_price')
                                    ->dehydrated(),
                            ])
                            ->columns(12)
                            ->defaultItems(0)
                            ->live()
                            ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set)),
                    ])
                    ->columnSpanFull(),

                Section::make('Ringkasan Biaya Transaksi')
                    ->description('Kalkulasi otomatis total biaya, diskon, dan grand total tagihan')
                    ->icon('heroicon-o-banknotes')
                    ->schema([
                        Grid::make(12)
                            ->schema([
                                TextInput::make('total_services')
                                    ->label('Total Jasa')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->readOnly()
                                    ->dehydrated()
                                    ->default(0)
                                    ->columnSpan(['default' => 12, 'md' => 2]),

                                TextInput::make('total_parts')
                                    ->label('Total Sparepart')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->readOnly()
                                    ->dehydrated()
                                    ->default(0)
                                    ->columnSpan(['default' => 12, 'md' => 2]),

                                Select::make('discount_type')
                                    ->label('Tipe Diskon')
                                    ->options([
                                        'percent' => 'Persen (%)',
                                        'fixed' => 'Nominal (Rp)',
                                    ])
                                    ->default('percent')
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set))
                                    ->columnSpan(['default' => 6, 'md' => 2]),

                                TextInput::make('discount_rate')
                                    ->label('Nilai Diskon')
                                    ->numeric()
                                    ->default(0)
                                    ->placeholder(fn (Get $get): string => $get('discount_type') === 'percent' ? 'Contoh: 25' : 'Contoh: 50000')
                                    ->prefix(fn (Get $get): ?string => $get('discount_type') === 'fixed' ? 'Rp' : null)
                                    ->suffix(fn (Get $get): ?string => $get('discount_type') === 'percent' ? '%' : null)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set))
                                    ->columnSpan(['default' => 6, 'md' => 2]),

                                TextInput::make('discount')
                                    ->label('Potongan Diskon')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->readOnly()
                                    ->dehydrated()
                                    ->default(0)
                                    ->columnSpan(['default' => 6, 'md' => 2]),

                                TextInput::make('grand_total')
                                    ->label('Grand Total Tagihan')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->readOnly()
                                    ->dehydrated()
                                    ->default(0)
                                    ->extraInputAttributes(['class' => 'font-bold text-xl text-primary-600'])
                                    ->columnSpan(['default' => 6, 'md' => 2]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function updateTotals(Get $get, Set $set): void
    {
        $services = $get('workOrderServices') ?? [];
        $totalServices = 0;
        foreach ($services as $service) {
            $totalServices += (float) ($service['price'] ?? 0);
        }
        $set('total_services', $totalServices);

        $parts = $get('workOrderParts') ?? [];
        $totalParts = 0;
        foreach ($parts as $part) {
            $totalParts += (float) ($part['subtotal'] ?? 0);
        }
        $set('total_parts', $totalParts);

        $subtotal = $totalServices + $totalParts;
        $discountType = $get('discount_type') ?? 'percent';
        $discountRate = (float) ($get('discount_rate') ?? 0);

        if ($discountType === 'percent') {
            $discountAmount = $subtotal * ($discountRate / 100);
        } else {
            $discountAmount = $discountRate;
        }

        $discountAmount = min($subtotal, max(0, $discountAmount));
        $set('discount', $discountAmount);

        $grandTotal = max(0, $subtotal - $discountAmount);
        $set('grand_total', $grandTotal);
    }
}
