<?php

namespace App\Filament\Resources\CategorytypeResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Guava\FilamentModalRelationManagers\Concerns\CanBeEmbeddedInModals;

class CategorieRelationManager extends RelationManager
{
    //use CanBeEmbeddedInModals;
    protected static string $relationship = 'categorie';
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                ->unique(ignoreRecord: true)
                ->required() // cannot empty
                ->maxLength(80), // max char 255
            Forms\Components\TextInput::make('slug')
                ->unique(ignoreRecord: true)
                ->required() // cannot empty
                ->maxLength(80), // max char 255

            Forms\Components\TextInput::make('name_de')
                ->maxLength(80), // max char 255

            Forms\Components\TextInput::make('name_fr')
                ->maxLength(80), // max char 255

            Forms\Components\TextInput::make('name_es')
                ->maxLength(80), // max char 255

            Forms\Components\TextInput::make('name_pl')
                ->maxLength(80), // max char 255

            Forms\Components\Checkbox::make('enabled'),
            Forms\Components\Checkbox::make('public'),
            Forms\Components\Select::make('type')
                ->options([
                    'location' => 'Location',
                    'text' => 'Text',
                    'polygon' => 'Polygon',
                ])
                ->default('location')
                ->required(),
            Forms\Components\FileUpload::make('file')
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
                Tables\Columns\ImageColumn::make('file'),
                Tables\Columns\BooleanColumn::make('enabled')
                    ->sortable(),
                Tables\Columns\BooleanColumn::make('public')
                    ->sortable(),
                Tables\Columns\SelectColumn::make('type')
                ->options([
                    'location' => 'Location',
                    'text' => 'Text',
                    'polygon' => 'Polygon',
                ]),
                Tables\Columns\TextColumn::make('name')
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_de')
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_fr')
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_es')
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_pl')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
