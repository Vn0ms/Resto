<?php

namespace App\Filament\Resources\PaymentSettings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PaymentSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('transfer_bank_name')->label('Bank Name'),
                TextInput::make('transfer_account_number')->label('Account Number'),
                TextInput::make('transfer_account_name')->label('Account Name'),
                FileUpload::make('qris_image')
                    ->image()
                    ->disk('public')
                    ->directory('qris'),
            ]);
    }
}
