<?php

namespace App\Filament\Resources\PdgalleryvotingResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Resources\PdgalleryvotingResource;
use Filament\Resources\Pages\EditRecord;

class EditPdgalleryvoting extends EditRecord
{
    protected static string $resource = PdgalleryvotingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
