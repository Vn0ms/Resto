<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('table_number')
                    ->searchable(),
                TextColumn::make('total_price')
                    ->numeric()
                    ->prefix('Rp ')
                    ->sortable(),
                TextColumn::make('payment_method')
                    ->searchable(),
                TextColumn::make('payment_status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid'          => 'success',
                        'pending'       => 'warning',
                        'failed'        => 'danger',
                        'manual_review' => 'info',
                        default         => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),

                Action::make('terima_pembayaran')
                    ->label('Terima Pembayaran')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Terima Pembayaran')
                    ->modalDescription('Apakah Anda yakin uang sudah masuk atau diterima? Status pesanan akan diubah menjadi diproses.')
                    ->modalSubmitActionLabel('Terima')
                    ->visible(fn (Order $record): bool => $record->payment_status === 'pending' || $record->payment_status === 'manual_review')
                    ->action(function (Order $record): void {
                        $record->update([
                            'payment_status' => 'paid',
                            'status' => 'processing'
                        ]);

                        Notification::make()
                            ->title('Pembayaran berhasil dikonfirmasi.')
                            ->success()
                            ->send();
                    }),

                Action::make('tolak_pembayaran')
                    ->label('Tolak Pembayaran')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Tolak Pembayaran')
                    ->modalDescription('Pembayaran tidak valid atau dana belum masuk. Pesanan akan dibatalkan.')
                    ->modalSubmitActionLabel('Tolak')
                    ->visible(fn (Order $record): bool => $record->payment_status === 'pending' || $record->payment_status === 'manual_review')
                    ->action(function (Order $record): void {
                        $record->update([
                            'payment_status' => 'failed',
                            'status' => 'cancelled'
                        ]);

                        Notification::make()
                            ->title('Pembayaran ditolak.')
                            ->danger()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

