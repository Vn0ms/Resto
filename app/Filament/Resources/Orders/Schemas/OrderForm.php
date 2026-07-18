<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('table_number')
                    ->required(),
                TextInput::make('total_price')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                Select::make('payment_method')
                    ->options([
                        'tunai' => 'Tunai',
                        'qris' => 'QRIS',
                        'transfer' => 'Transfer',
                    ]),
                Select::make('payment_status')
                    ->options([
                        'pending'       => 'Pending',
                        'paid'          => 'Paid',
                        'failed'        => 'Failed',
                        'manual_review' => 'Manual Review',
                    ])
                    ->required()
                    ->default('pending'),
                FileUpload::make('payment_proof')
                    ->label('Bukti Pembayaran')
                    ->image()
                    ->disk('public')
                    ->directory('payment-proofs')
                    ->nullable()
                    ->columnSpanFull(),
                Select::make('status')
                    ->options([
                        'pending'    => 'Pending',
                        'processing' => 'Processing',
                        'done'       => 'Done',
                        'cancelled'  => 'Cancelled',
                    ])
                    ->default('pending')
                    ->required(),
                \Filament\Forms\Components\Repeater::make('items')
                    ->schema([
                        TextInput::make('name')->required(),
                        TextInput::make('price')->numeric()->required(),
                        TextInput::make('qty')->numeric()->required(),
                        TextInput::make('sajian'),
                        TextInput::make('ons')
                            ->label('Ons')
                            ->nullable(),
                    ])
                    ->columnSpanFull()
                    ->disableItemCreation()
                    ->disableItemDeletion()
                    ->disableItemMovement(),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
