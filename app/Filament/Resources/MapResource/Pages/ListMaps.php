<?php

namespace App\Filament\Resources\MapResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Resources\MapResource;
use Filament\Resources\Pages\ListRecords;

class ListMaps extends ListRecords
{
    protected static string $resource = MapResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
