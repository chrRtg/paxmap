<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PdgallerycategoryResource\Pages;
use App\Filament\Resources\PdgallerycategoryResource\RelationManagers;
use App\Models\Pdgallerycategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PdgallerycategoryResource extends Resource
{
    protected static ?string $model = Pdgallerycategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationGroup = 'Gallery';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('slug')
                    ->unique(ignoreRecord: true)
                    ->required()
                    ->maxLength(80),

                Forms\Components\TextInput::make('name_en')
                    ->maxLength(80),
                Forms\Components\TextInput::make('name_de')
                    ->maxLength(80),
                Forms\Components\TextInput::make('name_fr')
                    ->maxLength(80),
                Forms\Components\TextInput::make('name_es')
                    ->maxLength(80),
                Forms\Components\TextInput::make('name_pl')
                    ->maxLength(80),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('order')
            ->paginated([25, 50, 100, 'all'])
            ->defaultSort('order')
            ->columns([
                Tables\Columns\TextColumn::make('order')
                    ->label('Order')
                    ->sortable(),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_en')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_de')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_fr')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_es')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_pl')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ImagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPdgallerycategories::route('/'),
            'create' => Pages\CreatePdgallerycategory::route('/create'),
            'edit' => Pages\EditPdgallerycategory::route('/{record}/edit'),
        ];
    }
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
