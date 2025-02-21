<?php

namespace App\Filament\Resources\PdserverResource\Pages;

use App\Filament\Resources\PdserverResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPdservers extends ListRecords
{
    protected static string $resource = PdserverResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
