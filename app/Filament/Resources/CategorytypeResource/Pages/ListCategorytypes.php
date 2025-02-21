<?php

namespace App\Filament\Resources\CategorytypeResource\Pages;

use App\Filament\Resources\CategorytypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCategorytypes extends ListRecords
{
    protected static string $resource = CategorytypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
