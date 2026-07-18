<?php

namespace App\Filament\Resources\Menus\Schemas;

use App\Models\Category;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\CheckboxList;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class MenuForm
{
    /**
     * Cek apakah category_id yang dipilih adalah kategori Minuman.
     */
    protected static function isMinuman(callable $get): bool
    {
        $categoryId = $get('category_id');
        if (! $categoryId) {
            return false;
        }
        $name = Category::find($categoryId)?->name ?? '';
        return str_contains(strtolower($name), 'minuman');
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->required()
                    ->live(),                          // reaktif agar section lain bisa conditional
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

                // ─── TYPE MINUMAN (hanya tampil jika kategori Minuman) ────
                Section::make('Type Minuman')
                    ->description('Pilih apakah minuman ini disajikan dalam versi Ice, Hot, atau keduanya.')
                    ->columnSpanFull()
                    ->hidden(fn ($get) => ! static::isMinuman($get))
                    ->schema([
                        CheckboxList::make('minuman_type')
                            ->label('Type')
                            ->options([
                                'ice' => '🧊 Ice (Es)',
                                'hot' => '☕ Hot (Panas)',
                            ])
                            ->columns(2)
                            ->columnSpanFull(),
                    ]),
                // ─────────────────────────────────────────────────────────

                // ─── TAMBAH ONS (disembunyikan jika kategori Minuman) ─────
                Section::make('Tambah Ons')
                    ->description('Aktifkan kategori ukuran ons dan tentukan rentang beratnya.')
                    ->columnSpanFull()
                    ->hidden(fn ($get) => static::isMinuman($get))
                    ->schema([

                        // ── Kecil ──
                        Checkbox::make('ons_ukuran.kecil.enabled')
                            ->label('Kecil')
                            ->live()
                            ->columnSpanFull(),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('ons_ukuran.kecil.dari')
                                    ->label('Dari (ons)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->placeholder('Contoh: 5'),
                                TextInput::make('ons_ukuran.kecil.ke')
                                    ->label('Ke (ons)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->placeholder('Contoh: 7'),
                            ])
                            ->hidden(fn ($get) => ! $get('ons_ukuran.kecil.enabled')),

                        // ── Sedang ──
                        Checkbox::make('ons_ukuran.sedang.enabled')
                            ->label('Sedang')
                            ->live()
                            ->columnSpanFull(),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('ons_ukuran.sedang.dari')
                                    ->label('Dari (ons)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->placeholder('Contoh: 8'),
                                TextInput::make('ons_ukuran.sedang.ke')
                                    ->label('Ke (ons)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->placeholder('Contoh: 10'),
                            ])
                            ->hidden(fn ($get) => ! $get('ons_ukuran.sedang.enabled')),

                        // ── Besar ──
                        Checkbox::make('ons_ukuran.besar.enabled')
                            ->label('Besar')
                            ->live()
                            ->columnSpanFull(),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('ons_ukuran.besar.dari')
                                    ->label('Dari (ons)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->placeholder('Contoh: 10'),
                                TextInput::make('ons_ukuran.besar.ke')
                                    ->label('Ke (ons)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->placeholder('Contoh: 12'),
                            ])
                            ->hidden(fn ($get) => ! $get('ons_ukuran.besar.enabled')),

                        // ── Harga per Ons ──
                        TextInput::make('ons_ukuran.harga_per_ons')
                            ->label('Harga per Ons')
                            ->helperText('Harga per 1 ons. Kosongkan untuk menggunakan harga menu sebagai harga per ons.')
                            ->numeric()
                            ->minValue(0)
                            ->prefix('Rp')
                            ->placeholder('Contoh: 20000')
                            ->columnSpanFull(),

                    ]),
                // ─────────────────────────────────────────────────────────

                // ─── PILIHAN SAJIAN (disembunyikan jika kategori Minuman) ─
                Repeater::make('sajian')
                    ->label('Pilihan Sajian')
                    ->helperText('Tambahkan pilihan sajian/cara penyajian (contoh: Saus Lada Hitam, Saus Padang). Biarkan kosong jika tidak ada pilihan.')
                    ->hidden(fn ($get) => static::isMinuman($get))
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
                // ─────────────────────────────────────────────────────────
            ]);
    }
}
