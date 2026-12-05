<?php

namespace App\Filament\Resources\PdgalleryimageResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Resources\PdgalleryimageResource;
use Filament\Resources\Pages\EditRecord;

class EditPdgalleryimage extends EditRecord
{
    protected static string $resource = PdgalleryimageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
