<?php

namespace App\Filament\Resources\CategorytypeResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Resources\CategorytypeResource;
use Filament\Resources\Pages\ListRecords;

class ListCategorytypes extends ListRecords
{
    protected static string $resource = CategorytypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
