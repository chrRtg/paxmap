<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\PdserverResource\Pages\ListPdservers;
use App\Filament\Resources\PdserverResource\Pages\CreatePdserver;
use App\Filament\Resources\PdserverResource\Pages\EditPdserver;
use App\Models\Pdserver;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class PdserverResource extends Resource
{
    protected static ?string $model = Pdserver::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-server';
    protected static string | \UnitEnum | null $navigationGroup = 'Map & Locations';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('region')
                    ->required() // cannot empty
                    ->maxLength(length: 80), // max char 255

                TextInput::make('name')
                    ->unique(ignoreRecord: true)
                    ->required() // cannot empty
                    ->maxLength(80), // max char 255
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->paginated([25, 50, 100, 'all'])
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                TextColumn::make('region')
                    ->searchable()
                    ->sortable(),
                    TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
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
            'index' => ListPdservers::route('/'),
            'create' => CreatePdserver::route('/create'),
            'edit' => EditPdserver::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }    
}
