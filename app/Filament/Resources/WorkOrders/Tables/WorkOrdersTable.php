<?php

namespace App\Filament\Resources\WorkOrders\Tables;

use App\Enums\PaymentStatus;
use App\Enums\WorkOrderStatus;
use App\Models\Invoice;
use App\Models\WorkOrder;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class WorkOrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label('No. WO')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('vehicle.license_plate')
                    ->label('Plat Nomor')
                    ->badge()
                    ->color('warning')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer.name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('current_odometer')
                    ->label('KM Masuk')
                    ->formatStateUsing(fn (?int $state): string => $state ? number_format($state, 0, ',', '.').' KM' : '-')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('invoice.invoice_number')
                    ->label('No. Invoice')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'gray')
                    ->default('-')
                    ->sortable(),
                TextColumn::make('total_services')
                    ->label('Jasa')
                    ->money('IDR', locale: 'id')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('total_parts')
                    ->label('Sparepart')
                    ->money('IDR', locale: 'id')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('discount')
                    ->label('Diskon')
                    ->money('IDR', locale: 'id')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('grand_total')
                    ->label('Grand Total')
                    ->money('IDR', locale: 'id')
                    ->weight('bold')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Waktu Masuk')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Servis')
                    ->options(WorkOrderStatus::class),
            ])
            ->recordActions([
                Action::make('generateInvoice')
                    ->label('Terbitkan Invoice')
                    ->icon('heroicon-o-receipt-percent')
                    ->color('warning')
                    ->visible(fn (WorkOrder $record): bool => ! $record->invoice)
                    ->requiresConfirmation()
                    ->modalHeading('Terbitkan Faktur Tagihan (Invoice)')
                    ->modalDescription('Apakah Anda yakin ingin menerbitkan invoice resmi untuk Work Order ini? Status servis akan otomatis diubah menjadi "Selesai".')
                    ->modalSubmitActionLabel('Ya, Terbitkan Invoice')
                    ->action(function (WorkOrder $record): void {
                        $invoiceNumber = 'INV-'.date('ym').'-'.str_pad((string) (Invoice::whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->count() + 1), 4, '0', STR_PAD_LEFT);

                        $invoice = Invoice::create([
                            'invoice_number' => $invoiceNumber,
                            'work_order_id' => $record->id,
                            'invoice_date' => now(),
                            'due_date' => now()->addDays(7),
                            'grand_total' => $record->grand_total,
                            'paid_amount' => 0,
                            'payment_status' => PaymentStatus::Unpaid,
                        ]);

                        $record->update(['status' => WorkOrderStatus::Completed]);

                        Notification::make()
                            ->title("Invoice {$invoiceNumber} berhasil diterbitkan!")
                            ->success()
                            ->send();
                    }),

                Action::make('viewInvoice')
                    ->label('Lihat Invoice')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('success')
                    ->visible(fn (WorkOrder $record): bool => (bool) $record->invoice)
                    ->url(fn (WorkOrder $record): string => route('filament.admin.resources.invoices.edit', ['record' => $record->invoice->id])),

                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
