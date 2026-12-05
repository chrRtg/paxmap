<?php

namespace App\Filament\Resources\PdlocationResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Resources\PdlocationResource;
use Filament\Resources\Pages\ListRecords;

class ListPdlocations extends ListRecords
{
    protected static string $resource = PdlocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
