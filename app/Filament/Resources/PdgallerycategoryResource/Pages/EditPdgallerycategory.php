<?php

namespace App\Filament\Resources\PdgallerycategoryResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Resources\PdgallerycategoryResource;
use Filament\Resources\Pages\EditRecord;

class EditPdgallerycategory extends EditRecord
{
    protected static string $resource = PdgallerycategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
