<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\PdgalleryvotingResource\Pages\ListPdgalleryvotings;
use App\Filament\Resources\PdgalleryvotingResource\Pages\CreatePdgalleryvoting;
use App\Filament\Resources\PdgalleryvotingResource\Pages\EditPdgalleryvoting;
use App\Models\Pdgalleryvoting;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class PdgalleryvotingResource extends Resource
{
    protected static ?string $model = Pdgalleryvoting::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-photo';

    protected static string | \UnitEnum | null $navigationGroup = 'Gallery';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('pdgalleryimage_id')
                    ->relationship('pdgalleryimage', 'id')
                    ->required(),
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                TextInput::make('vote')
                    ->required()
                    ->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('pdgalleryimage.id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('vote')
                    ->numeric()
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPdgalleryvotings::route('/'),
            'create' => CreatePdgalleryvoting::route('/create'),
            'edit' => EditPdgalleryvoting::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
