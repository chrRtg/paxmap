<?php

namespace App\Filament\Resources\CategorytypeResource\RelationManagers;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class CategorieRelationManager extends RelationManager
{
    protected static string $relationship = 'categorie';
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                ->unique(ignoreRecord: true)
                ->required() // cannot empty
                ->maxLength(80), // max char 255
            TextInput::make('slug')
                ->unique(ignoreRecord: true)
                ->required() // cannot empty
                ->maxLength(80), // max char 255

            TextInput::make('name_de')
                ->maxLength(80), // max char 255

            TextInput::make('name_fr')
                ->maxLength(80), // max char 255

            TextInput::make('name_es')
                ->maxLength(80), // max char 255

            TextInput::make('name_pl')
                ->maxLength(80), // max char 255

            Checkbox::make('enabled'),
            Checkbox::make('public'),
            Select::make('type')
                ->options([
                    'location' => 'Location',
                    'text' => 'Text',
                    'polygon' => 'Polygon',
                ])
                ->default('location')
                ->required(),
            FileUpload::make('file')
                ->image()
                ->panelLayout('compact')
                ->imagePreviewHeight('64')
                ->imageResizeMode('cover')
                ->imageCropAspectRatio('1:1')
                ->imageResizeTargetWidth('64')
                ->imageResizeTargetHeight('64'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->paginated([25, 50, 100, 'all'])
            ->recordTitleAttribute('id')
            ->columns([
                ImageColumn::make('file'),
                IconColumn::make('enabled')
                    ->boolean()
                    ->sortable(),
                IconColumn::make('public')
                    ->boolean()
                    ->sortable(),
                SelectColumn::make('type')
                ->options([
                    'location' => 'Location',
                    'text' => 'Text',
                    'polygon' => 'Polygon',
                ]),
                TextColumn::make('name')
                    ->sortable(),
                TextColumn::make('name_de')
                    ->sortable(),
                TextColumn::make('name_fr')
                    ->sortable(),
                TextColumn::make('name_es')
                    ->sortable(),
                TextColumn::make('name_pl')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
