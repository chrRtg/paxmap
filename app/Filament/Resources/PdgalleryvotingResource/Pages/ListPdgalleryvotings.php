<?php

namespace App\Filament\Resources\PdgalleryvotingResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Resources\PdgalleryvotingResource;
use Filament\Resources\Pages\ListRecords;

class ListPdgalleryvotings extends ListRecords
{
    protected static string $resource = PdgalleryvotingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
