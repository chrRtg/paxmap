<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PdserverResource\Pages;
use App\Filament\Resources\PdserverResource\RelationManagers;
use App\Models\Pdserver;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PdserverResource extends Resource
{
    protected static ?string $model = Pdserver::class;

    protected static ?string $navigationIcon = 'heroicon-o-server';
    protected static ?string $navigationGroup = 'Map & Locations';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('region')
                    ->unique(ignoreRecord: true)
                    ->required() // cannot empty
                    ->maxLength(length: 80), // max char 255

                Forms\Components\TextInput::make('name')
                    ->unique(ignoreRecord: true)
                    ->required() // cannot empty
                    ->maxLength(80), // max char 255
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->paginated([25, 50, 100, 'all'])
            ->columns([
                Tables\Columns\TextColumn::make('region')
                    ->searchable()
                    ->sortable(),
                    Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),                                    //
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPdservers::route('/'),
            'create' => Pages\CreatePdserver::route('/create'),
            'edit' => Pages\EditPdserver::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }    
}
