<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use App\Services\OcrService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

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

                Action::make('verify_ocr')
                    ->label('Verifikasi OCR')
                    ->icon('heroicon-o-viewfinder-circle')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Pembayaran via OCR')
                    ->modalDescription('Sistem akan membaca bukti transfer dan mencocokkan nominal secara otomatis.')
                    ->modalSubmitActionLabel('Verifikasi Sekarang')
                    ->visible(fn (Order $record): bool => (bool) $record->payment_proof)
                    ->action(function (Order $record): void {
                        $imagePath = Storage::disk('public')->path($record->payment_proof);

                        $ocrService = new OcrService();
                        $rawText    = $ocrService->extractText($imagePath);

                        $extracted = null;

                        if ($rawText !== null) {
                            /*
                             * Handles Indonesian Rupiah formats:
                             *   "Rp 150.000"   → 150000
                             *   "Rp150.000,00" → 150000
                             *   "150000"        → 150000
                             *   "150.000,00"    → 150000
                             */
                            if (preg_match('/(?:Rp\.?\s*)?([\d]{1,3}(?:[.\s]\d{3})*(?:,\d{2})?|\d+)/', $rawText, $matches)) {
                                // Strip everything that is not a digit, except a trailing comma group
                                $amountStr = $matches[1];
                                // Remove thousands separators (dots) and strip optional cents (,XX)
                                $amountStr = preg_replace('/\./', '', $amountStr);   // remove dot separators
                                $amountStr = preg_replace('/,\d{2}$/', '', $amountStr); // strip ,00 cents
                                $amountStr = preg_replace('/[^\d]/', '', $amountStr);   // final clean

                                $extracted = (int) $amountStr;
                            }
                        }

                        if ($extracted !== null && $extracted === (int) $record->total_price) {
                            $record->update(['payment_status' => 'paid']);

                            Notification::make()
                                ->title('Verifikasi berhasil! Nominal sesuai.')
                                ->success()
                                ->send();
                        } else {
                            $record->update(['payment_status' => 'manual_review']);

                            $reason = $rawText === null
                                ? 'Gagal membaca teks dari gambar.'
                                : "Nominal terdeteksi: Rp " . number_format((float) ($extracted ?? 0), 0, ',', '.') . ', expected: Rp ' . number_format((float) $record->total_price, 0, ',', '.') . '.';

                            Notification::make()
                                ->title('Nominal tidak sesuai. Perlu tinjauan manual.')
                                ->body($reason)
                                ->warning()
                                ->send();
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

