<?php

namespace App\Filament\Resources\PdgallerycategoryResource\Pages;

use App\Filament\Resources\PdgallerycategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPdgallerycategory extends EditRecord
{
    protected static string $resource = PdgallerycategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
