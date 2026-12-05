<?php

namespace App\Filament\Resources\PdgallerycategoryResource\RelationManagers;

use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\AttachAction;
use Filament\Actions\DetachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DetachBulkAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Forms;
use Filament\Tables\Table;

class ImagesRelationManager extends RelationManager
{
    protected static string $relationship = 'images';

    public function form(Schema $schema): Schema
    {
        // For belongsToMany attach forms, Filament will use select automatically.
        return $schema->components([
            // No additional fields needed when attaching existing images.
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('filename')
            ->columns([
                TextColumn::make('id')->sortable(),
                TextColumn::make('filename')->searchable()->sortable(),
                TextColumn::make('path')->searchable()->sortable(),
                TextColumn::make('user.name')->sortable()->label('User'),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->headerActions([
                AttachAction::make(),
            ])
            ->recordActions([
                DetachAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DetachBulkAction::make(),
                ]),
            ]);
    }
}
