<?php

namespace App\Filament\Resources\CategorytypeResource\Pages;

use App\Filament\Resources\CategorytypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditCategorytype extends EditRecord
{
    protected static string $resource = CategorytypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Categorytype changed')
            ->body('The Categorytype record has been changed successfully.');
    }
}
