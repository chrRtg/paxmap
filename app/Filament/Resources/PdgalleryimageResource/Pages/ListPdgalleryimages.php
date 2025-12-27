<?php

namespace App\Filament\Resources\PdgalleryimageResource\Pages;

use App\Filament\Resources\PdgalleryimageResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPdgalleryimages extends ListRecords
{
    protected static string $resource = PdgalleryimageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No create action; list-only with delete capability in table
        ];
    }
}
