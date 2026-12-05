<?php

namespace App\Filament\Resources\UserResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    /**
     * discord_id is hidden on the model and not mass assignable (the public
     * registration must not set it), so fill and save it explicitly.
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['discord_id'] = $this->getRecord()->discord_id;

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        if (array_key_exists('discord_id', $data)) {
            $record->discord_id = $data['discord_id'] ?: null;
        }

        return parent::handleRecordUpdate($record, Arr::except($data, 'discord_id'));
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /**
     * redirect to Index page after a successful create
     * @return string
     */
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
    
    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('User changed')
            ->body('The user record has been changed successfully.');
    }
}
