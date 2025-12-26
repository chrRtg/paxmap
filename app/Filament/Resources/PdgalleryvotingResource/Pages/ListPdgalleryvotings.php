<?php

namespace App\Filament\Resources\PdgalleryvotingResource\Pages;

use App\Filament\Resources\PdgalleryvotingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPdgalleryvotings extends ListRecords
{
    protected static string $resource = PdgalleryvotingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
