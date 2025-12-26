<?php

namespace App\Filament\Resources\PdgalleryvotingResource\Pages;

use App\Filament\Resources\PdgalleryvotingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPdgalleryvoting extends EditRecord
{
    protected static string $resource = PdgalleryvotingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
