<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\PdgallerycategoryResource\RelationManagers\ImagesRelationManager;
use App\Filament\Resources\PdgallerycategoryResource\Pages\ListPdgallerycategories;
use App\Filament\Resources\PdgallerycategoryResource\Pages\CreatePdgallerycategory;
use App\Filament\Resources\PdgallerycategoryResource\Pages\EditPdgallerycategory;
use App\Models\Pdgallerycategory;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class PdgallerycategoryResource extends Resource
{
    protected static ?string $model = Pdgallerycategory::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-tag';
    protected static string | \UnitEnum | null $navigationGroup = 'Gallery';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                    ->unique(ignoreRecord: true)
                    ->required()
                    ->maxLength(80),

                TextInput::make('name_en')
                    ->maxLength(80),
                TextInput::make('name_de')
                    ->maxLength(80),
                TextInput::make('name_fr')
                    ->maxLength(80),
                TextInput::make('name_es')
                    ->maxLength(80),
                TextInput::make('name_pl')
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
                TextColumn::make('order')
                    ->label('Order')
                    ->sortable(),
                TextColumn::make('slug')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name_en')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name_de')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name_fr')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name_es')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name_pl')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ImagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPdgallerycategories::route('/'),
            'create' => CreatePdgallerycategory::route('/create'),
            'edit' => EditPdgallerycategory::route('/{record}/edit'),
        ];
    }
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
