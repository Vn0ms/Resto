<?php

namespace App\Filament\Resources\PaketMenus\Pages;

use App\Filament\Resources\PaketMenus\PaketMenuResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPaketMenu extends EditRecord
{
    protected static string $resource = PaketMenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
