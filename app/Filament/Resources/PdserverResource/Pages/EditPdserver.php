<?php

namespace App\Filament\Resources\PdserverResource\Pages;

use App\Filament\Resources\PdserverResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPdserver extends EditRecord
{
    protected static string $resource = PdserverResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
