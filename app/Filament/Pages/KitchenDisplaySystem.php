<?php

namespace App\Filament\Pages;

use App\Models\Order;
use Filament\Pages\Page;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Tables\Columns\Layout\View;
use Filament\Actions\Action;
use Filament\Support\Enums\Width;

class KitchenDisplaySystem extends Page implements HasTable
{
    use InteractsWithTable, \BezhanSalleh\FilamentShield\Traits\HasPageShield;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-fire';
    protected static ?string $navigationLabel = 'Dapur (KDS)';
    protected static ?string $title = 'Kitchen Display System';
    protected static string|\UnitEnum|null $navigationGroup = 'Dasbor';
    protected string $view = 'filament.pages.kitchen-display-system';
    
    protected static ?int $navigationSort = 2;

    public function getMaxContentWidth(): Width|string|null
    {
        return Width::Full;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Order::query()->whereIn('status', ['pending', 'processing'])->orderBy('created_at', 'asc')
            )
            ->poll('5s')
            ->contentGrid([
                'md' => 2,
                'xl' => 3,
                '2xl' => 4,
            ])
            ->columns([
                View::make('filament.tables.columns.kds-card'),
            ])
            ->actions([
                Action::make('mulai_masak')
                    ->label('Mulai Masak')
                    ->icon('heroicon-m-fire')
                    ->color('warning')
                    ->button()
                    ->visible(fn (Order $record): bool => $record->status === 'pending')
                    ->action(function (Order $record) {
                        $record->update(['status' => 'processing']);
                    }),
                
                Action::make('siap_disajikan')
                    ->label('Siap Disajikan')
                    ->icon('heroicon-m-check-circle')
                    ->color('success')
                    ->button()
                    ->visible(fn (Order $record): bool => $record->status === 'processing')
                    ->action(function (Order $record) {
                        // Di asumsikan 'done'
                        $record->update(['status' => 'done']);
                    }),
            ]);
    }
}
