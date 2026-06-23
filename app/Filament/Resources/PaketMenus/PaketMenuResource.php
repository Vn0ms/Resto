<?php

namespace App\Filament\Resources\PaketMenus;

use App\Filament\Resources\PaketMenus\Pages\CreatePaketMenu;
use App\Filament\Resources\PaketMenus\Pages\EditPaketMenu;
use App\Filament\Resources\PaketMenus\Pages\ListPaketMenus;
use App\Filament\Resources\PaketMenus\Schemas\PaketMenuForm;
use App\Filament\Resources\PaketMenus\Tables\PaketMenusTable;
use App\Models\PaketMenu;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PaketMenuResource extends Resource
{
    protected static ?string $model = PaketMenu::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGift;
    protected static ?string $navigationLabel = 'Paket Menu';
    protected static ?string $modelLabel = 'Paket Menu';
    protected static ?string $pluralModelLabel = 'Paket Menu';
    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return PaketMenuForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaketMenusTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListPaketMenus::route('/'),
            'create' => CreatePaketMenu::route('/create'),
            'edit'   => EditPaketMenu::route('/{record}/edit'),
        ];
    }
}
