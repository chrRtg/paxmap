<?php

namespace App\Filament\Resources\PdgallerycategoryResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Resources\PdgallerycategoryResource;
use Filament\Resources\Pages\ListRecords;

class ListPdgallerycategories extends ListRecords
{
    protected static string $resource = PdgallerycategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
