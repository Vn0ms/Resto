<?php

namespace App\Filament\Resources\PaketMenus\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PaketMenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_paket')
                    ->label('Nama Paket')
                    ->required()
                    ->maxLength(255),

                TextInput::make('porsi')
                    ->label('Porsi')
                    ->placeholder('Contoh: Untuk 2-3 Orang')
                    ->required()
                    ->maxLength(255),

                TextInput::make('harga_normal')
                    ->label('Harga Normal (coret, opsional)')
                    ->numeric()
                    ->prefix('Rp')
                    ->nullable(),

                TextInput::make('harga_promo')
                    ->label('Harga Promo')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                FileUpload::make('gambar')
                    ->label('Gambar Paket')
                    ->image()
                    ->disk('public')
                    ->directory('paket-menus')
                    ->columnSpanFull(),

                Repeater::make('isi_paket')
                    ->label('Isi Paket')
                    ->schema([
                        TextInput::make('item')
                            ->label('Item Menu')
                            ->required()
                            ->placeholder('Contoh: Nasi Goreng Spesial'),
                    ])
                    ->addActionLabel('+ Tambah Item')
                    ->columnSpanFull()
                    ->collapsible(),

                Toggle::make('is_active')
                    ->label('Tampilkan di Frontend')
                    ->default(true),
            ]);
    }
}
