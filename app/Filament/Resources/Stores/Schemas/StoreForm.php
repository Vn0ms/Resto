<?php

namespace App\Filament\Resources\Stores\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class StoreForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('logo')
                    ->label('Logo')
                    ->image()
                    ->disk('public')
                    ->directory('stores'),
                TextInput::make('name')
                    ->label('Nama Toko')
                    ->required()
                    ->maxLength(255),
                TextInput::make('hours')
                    ->label('Jam Operasional')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}
