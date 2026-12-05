<?php

namespace App\Filament\Resources\PdlocationResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Resources\PdlocationResource;
use Filament\Resources\Pages\EditRecord;

class EditPdlocation extends EditRecord
{
    protected static string $resource = PdlocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
