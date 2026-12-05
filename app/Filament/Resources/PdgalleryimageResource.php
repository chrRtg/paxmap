<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\PdgalleryimageResource\Pages\ListPdgalleryimages;
use App\Models\Pdgalleryimage;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class PdgalleryimageResource extends Resource
{
    protected static ?string $model = Pdgalleryimage::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-star';

    protected static string | \UnitEnum | null $navigationGroup = 'Gallery';
    protected static ?int $navigationSort = -99;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('path')
                    ->required()
                    ->maxLength(255),
                TextInput::make('filename')
                    ->required()
                    ->maxLength(255),
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Select::make('pdserver_id')
                    ->relationship('pdserver', 'name'),
                Select::make('pdlocation_id')
                    ->relationship('pdlocation', 'id'),
                Textarea::make('description')
                    ->rows(3)
                    ->maxLength(4000),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('path')
                    ->disk('public')
                    ->imageHeight(128)
                    ->label('Image'),
                TextColumn::make('user.name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('pdserver.name')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('pdlocation.categorie.categoryType.name')
                    ->label('Category Type')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('pdlocation.categorie.name')
                    ->label('Category')
                    ->sortable(),
                TextColumn::make('categories')
                    ->badge()
                    ->label('Gallery Categories')
                    // Use slug since Pdgallerycategory has no generic `name` field
                    ->state(fn(Pdgalleryimage $record) => $record->categories->pluck('slug')->all())
                    ->searchable(),
                TextColumn::make('description')
                    ->label('Description')
                    ->wrap()
                    ->toggleable(isToggledHiddenByDefault: false),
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
                SelectFilter::make('user')
                    ->label('User')
                    ->relationship('user', 'name')
                    ->searchable(),
                SelectFilter::make('categorie')
                    ->label('Category')
                    ->relationship('pdlocation.categorie', 'name')
                    ->searchable(),
                SelectFilter::make('categories')
                    ->label('Gallery Categories')
                    ->relationship('categories', 'slug')
                    ->multiple()
                    ->searchable(),
            ])
            ->recordActions([
                DeleteAction::make(),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPdgalleryimages::route('/'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
