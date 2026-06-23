<?php

namespace App\Filament\Resources\PaketMenus\Pages;

use App\Filament\Resources\PaketMenus\PaketMenuResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPaketMenus extends ListRecords
{
    protected static string $resource = PaketMenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
