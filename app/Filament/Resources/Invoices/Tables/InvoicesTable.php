<?php

namespace App\Filament\Resources\Invoices\Tables;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Invoice;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class InvoicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invoice_number')
                    ->label('No. Invoice')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('workOrder.vehicle.license_plate')
                    ->label('Plat Nomor')
                    ->badge()
                    ->color('warning')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('workOrder.customer.name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('invoice_date')
                    ->label('Tgl Faktur')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('grand_total')
                    ->label('Grand Total')
                    ->money('IDR', locale: 'id')
                    ->weight('bold')
                    ->sortable(),
                TextColumn::make('paid_amount')
                    ->label('Dibayar')
                    ->money('IDR', locale: 'id')
                    ->color('success')
                    ->sortable(),
                TextColumn::make('remaining')
                    ->label('Sisa Tagihan')
                    ->state(fn (Invoice $record): float => max(0, (float) ($record->grand_total - $record->paid_amount)))
                    ->money('IDR', locale: 'id')
                    ->color(fn (float $state): string => $state > 0 ? 'danger' : 'gray')
                    ->weight(fn (float $state): string => $state > 0 ? 'bold' : 'normal'),
                TextColumn::make('payment_status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('payment_status')
                    ->label('Status Pembayaran')
                    ->options(PaymentStatus::class),
            ])
            ->recordActions([
                Action::make('recordPayment')
                    ->label('Bayar')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->visible(fn (Invoice $record): bool => $record->payment_status !== PaymentStatus::Paid)
                    ->form([
                        DatePicker::make('payment_date')
                            ->label('Tanggal Pembayaran')
                            ->default(now())
                            ->required(),
                        TextInput::make('amount')
                            ->label('Jumlah Bayar')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(fn (Invoice $record): float => max(0, (float) ($record->grand_total - $record->paid_amount)))
                            ->required(),
                        Select::make('method')
                            ->label('Metode Pembayaran')
                            ->options(PaymentMethod::class)
                            ->default(PaymentMethod::Cash)
                            ->required(),
                        TextInput::make('reference_number')
                            ->label('No. Ref / Catatan Bukti')
                            ->placeholder('e.g. Bukti transfer BCA, QRIS'),
                    ])
                    ->action(function (Invoice $record, array $data): void {
                        $record->payments()->create([
                            'payment_date' => $data['payment_date'],
                            'amount' => $data['amount'],
                            'method' => $data['method'],
                            'reference_number' => $data['reference_number'] ?? null,
                        ]);
                        $record->recalculatePaymentStatus();

                        Notification::make()
                            ->title('Pembayaran berhasil dicatat!')
                            ->success()
                            ->send();
                    }),

                Action::make('printInvoice')
                    ->label('Nota A4')
                    ->icon('heroicon-o-printer')
                    ->color('primary')
                    ->url(fn (Invoice $record): string => route('invoices.print', ['invoice' => $record->id]), true),

                Action::make('printThermal')
                    ->label('Struk')
                    ->icon('heroicon-o-ticket')
                    ->color('gray')
                    ->url(fn (Invoice $record): string => route('invoices.print', ['invoice' => $record->id, 'format' => 'thermal']), true),

                Action::make('sendWhatsApp')
                    ->label('WA')
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->color('success')
                    ->visible(fn (Invoice $record): bool => ! empty($record->workOrder?->customer?->phone))
                    ->url(function (Invoice $record): ?string {
                        $customer = $record->workOrder?->customer;
                        if (! $customer || ! $customer->phone) {
                            return null;
                        }

                        $phone = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $customer->phone));
                        $grandTotal = number_format($record->grand_total, 0, ',', '.');
                        $paid = number_format($record->paid_amount, 0, ',', '.');
                        $remaining = number_format(max(0, $record->grand_total - $record->paid_amount), 0, ',', '.');
                        $status = $record->payment_status->getLabel();
                        $plate = $record->workOrder?->vehicle?->license_plate ?? '-';

                        $text = "Halo Bapak/Ibu {$customer->name},\n\n"
                            ."Berikut rincian faktur servis mobil Anda di *BENGKEL-KU*:\n"
                            ."📄 *No. Invoice:* {$record->invoice_number}\n"
                            ."🚗 *Plat Nomor:* {$plate}\n"
                            ."💰 *Total Biaya:* Rp {$grandTotal}\n"
                            ."💵 *Sudah Dibayar:* Rp {$paid}\n"
                            ."📌 *Sisa Tagihan:* Rp {$remaining}\n"
                            ."🏷️ *Status:* {$status}\n\n"
                            .'Terima kasih atas kepercayaan Anda mempercayakan perawatan kendaraan di bengkel kami!';

                        return 'https://wa.me/'.$phone.'?text='.urlencode($text);
                    }, true),

                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
