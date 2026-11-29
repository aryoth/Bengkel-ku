<?php

namespace App\Filament\Resources\Invoices\RelationManagers;

use App\Enums\PaymentMethod;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'payments';

    protected static ?string $title = 'Riwayat Pembayaran Kasir';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('payment_date')
                    ->label('Tanggal Pembayaran')
                    ->default(now())
                    ->required(),
                TextInput::make('amount')
                    ->label('Nominal Pembayaran')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->default(fn (): float => max(0, (float) ($this->getOwnerRecord()->grand_total - $this->getOwnerRecord()->paid_amount))),
                Select::make('method')
                    ->label('Metode Pembayaran')
                    ->options(PaymentMethod::class)
                    ->default(PaymentMethod::Cash)
                    ->required(),
                TextInput::make('reference_number')
                    ->label('No. Referensi / Catatan')
                    ->placeholder('e.g. Bukti transfer BCA, QRIS'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('amount')
            ->columns([
                TextColumn::make('payment_date')
                    ->label('Tanggal Bayar')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('amount')
                    ->label('Jumlah Bayar')
                    ->money('IDR', locale: 'id')
                    ->weight('bold')
                    ->color('success')
                    ->sortable(),
                TextColumn::make('method')
                    ->label('Metode')
                    ->badge(),
                TextColumn::make('reference_number')
                    ->label('No. Referensi / Keterangan')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('+ Catat Pembayaran')
                    ->after(fn () => $this->getOwnerRecord()->recalculatePaymentStatus()),
            ])
            ->recordActions([
                EditAction::make()
                    ->after(fn () => $this->getOwnerRecord()->recalculatePaymentStatus()),
                DeleteAction::make()
                    ->after(fn () => $this->getOwnerRecord()->recalculatePaymentStatus()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->after(fn () => $this->getOwnerRecord()->recalculatePaymentStatus()),
                ]),
            ]);
    }
}
