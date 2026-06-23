<?php

namespace App\Filament\Resources\Menus\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->required(),
                TextInput::make('name')
                    ->label('Nama Menu')
                    ->required()
                    ->maxLength(255),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->label('Harga')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                FileUpload::make('image')
                    ->label('Gambar')
                    ->image()
                    ->disk('public')
                    ->directory('menus'),

                Repeater::make('sajian')
                    ->label('Pilihan Sajian')
                    ->helperText('Tambahkan pilihan sajian/cara penyajian (contoh: Saus Lada Hitam, Saus Padang). Biarkan kosong jika tidak ada pilihan.')
                    ->schema([
                        TextInput::make('nama')
                            ->label('Nama Sajian')
                            ->required()
                            ->placeholder('Contoh: Saus Lada Hitam'),
                    ])
                    ->addActionLabel('+ Tambah Sajian')
                    ->columnSpanFull()
                    ->collapsible()
                    ->defaultItems(0),
            ]);
    }
}
