<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PdgalleryimageResource\Pages;
use App\Filament\Resources\PdgalleryimageResource\RelationManagers;
use App\Models\Pdgalleryimage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PdgalleryimageResource extends Resource
{
    protected static ?string $model = Pdgalleryimage::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';

    protected static ?string $navigationGroup = 'Gallery';
    protected static ?int $navigationSort = -99;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('path')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('filename')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Forms\Components\Select::make('pdserver_id')
                    ->relationship('pdserver', 'name'),
                Forms\Components\Select::make('pdlocation_id')
                    ->relationship('pdlocation', 'id'),
                Forms\Components\Textarea::make('description')
                    ->rows(3)
                    ->maxLength(4000),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('path')
                    ->disk('public')
                    ->height(128)
                    ->label('Image'),
                Tables\Columns\TextColumn::make('user.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pdserver.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pdlocation.categorie.categoryType.name')
                    ->label('Category Type')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('pdlocation.categorie.name')
                    ->label('Category')
                    ->sortable(),
                Tables\Columns\TagsColumn::make('categories')
                    ->label('Gallery Categories')
                    // Use slug since Pdgallerycategory has no generic `name` field
                    ->state(fn(\App\Models\Pdgalleryimage $record) => $record->categories->pluck('slug')->all())
                    ->separator(', ')
                    ->searchable(),
                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->wrap()
                    ->toggleable(isToggledHiddenByDefault: false),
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
                Tables\Filters\SelectFilter::make('user')
                    ->label('User')
                    ->relationship('user', 'name')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('categorie')
                    ->label('Category')
                    ->relationship('pdlocation.categorie', 'name')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('categories')
                    ->label('Gallery Categories')
                    ->relationship('categories', 'slug')
                    ->multiple()
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPdgalleryimages::route('/'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
