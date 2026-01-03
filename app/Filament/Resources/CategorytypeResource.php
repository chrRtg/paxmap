<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategorytypeResource\Pages;
use App\Filament\Resources\CategorytypeResource\RelationManagers;
use App\Filament\Resources\CategorytypeResource\RelationManagers\CategorieRelationManager;
use App\Models\Categorytype;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Guava\FilamentModalRelationManagers\Actions\Table\RelationManagerAction;

class CategorytypeResource extends Resource
{
    protected static ?string $model = Categorytype::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Map & Locations';
    protected static ?int $navigationSort = 2;


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->unique(ignoreRecord: true)
                    ->required() // cannot empty
                    ->maxLength(80), // max char 255

                Forms\Components\TextInput::make('machine_name')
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

                Forms\Components\Checkbox::make('is_flat'),
                Forms\Components\Checkbox::make('mapspecific'),

                Forms\Components\TextInput::make('order')
                    ->numeric()
                    ->default(0),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('order', 'desc')
            ->reorderable('order')
            ->paginated(false)
            ->columns([
                Tables\Columns\TextColumn::make('order')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                    Tables\Columns\TextColumn::make('name_de')
                    ->searchable()
                    ->sortable(),
                    Tables\Columns\TextColumn::make('name_fr')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_flat')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\IconColumn::make('mapspecific')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->sortable(),
                Tables\Columns\TextColumn::make('categorie_count')->counts('categorie'),
            ])
            ->filters([
                //
            ])
            ->actions([
                RelationManagerAction::make('categorie-relation-manager')
                    ->label('Categories')
                    ->relationManager(CategorieRelationManager::make()),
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
            RelationManagers\CategorieRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategorytypes::route('/'),
            'create' => Pages\CreateCategorytype::route('/create'),
            'edit' => Pages\EditCategorytype::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
