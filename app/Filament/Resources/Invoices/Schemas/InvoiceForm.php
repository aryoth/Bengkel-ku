<?php

namespace App\Filament\Resources\Invoices\Schemas;

use App\Enums\PaymentStatus;
use App\Models\Invoice;
use App\Models\WorkOrder;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class InvoiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Informasi Faktur & Transaksi Servis')
                    ->description('Rincian penagihan invoice servis bengkel')
                    ->icon('heroicon-o-receipt-percent')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('invoice_number')
                                    ->label('Nomor Invoice')
                                    ->default(fn (): string => 'INV-'.date('ym').'-'.str_pad((string) (Invoice::whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->count() + 1), 4, '0', STR_PAD_LEFT))
                                    ->readOnly()
                                    ->dehydrated()
                                    ->required(),
                                DatePicker::make('invoice_date')
                                    ->label('Tanggal Faktur')
                                    ->default(now())
                                    ->required(),
                                DatePicker::make('due_date')
                                    ->label('Jatuh Tempo')
                                    ->default(now()->addDays(7)),
                            ]),
                        Select::make('work_order_id')
                            ->label('Pilih Work Order (Surat Perintah Kerja)')
                            ->relationship('workOrder')
                            ->getOptionLabelFromRecordUsing(fn (WorkOrder $record): string => "{$record->order_number} - Plat: {$record->vehicle?->license_plate} ({$record->customer?->name}) - Total: Rp ".number_format($record->grand_total, 0, ',', '.'))
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function (?int $state, Set $set): void {
                                if ($state && $wo = WorkOrder::find($state)) {
                                    $set('grand_total', (float) $wo->grand_total);
                                }
                            })
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Status & Total Tagihan')
                    ->description('Nominal tagihan dan status pelunasan pembayaran kasir')
                    ->icon('heroicon-o-banknotes')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('grand_total')
                                    ->label('Grand Total Tagihan')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->readOnly()
                                    ->dehydrated()
                                    ->default(0)
                                    ->extraInputAttributes(['class' => 'font-bold text-lg text-primary-600']),
                                TextInput::make('paid_amount')
                                    ->label('Jumlah Sudah Dibayar')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->readOnly()
                                    ->dehydrated()
                                    ->default(0)
                                    ->extraInputAttributes(['class' => 'font-semibold text-success-600']),
                                Select::make('payment_status')
                                    ->label('Status Pelunasan')
                                    ->options(PaymentStatus::class)
                                    ->default(PaymentStatus::Unpaid)
                                    ->disabled()
                                    ->dehydrated(),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
