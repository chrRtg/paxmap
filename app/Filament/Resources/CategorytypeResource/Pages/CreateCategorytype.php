<?php

namespace App\Filament\Resources\CategorytypeResource\Pages;

use App\Filament\Resources\CategorytypeResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateCategorytype extends CreateRecord
{
    protected static string $resource = CategorytypeResource::class;
    protected static bool $canCreateAnother = false;

    /**
     * redirect to Index page after a successful create
     * @return string
     */
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Categorytype created')
            ->body('The Categorytype has been created successfully.');
    }
}
