<?php

namespace App\Filament\Resources\PdserverResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Resources\PdserverResource;
use Filament\Resources\Pages\ListRecords;

class ListPdservers extends ListRecords
{
    protected static string $resource = PdserverResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
