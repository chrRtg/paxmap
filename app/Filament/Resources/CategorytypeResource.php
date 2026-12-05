<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Checkbox;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\CategorytypeResource\Pages\ListCategorytypes;
use App\Filament\Resources\CategorytypeResource\Pages\CreateCategorytype;
use App\Filament\Resources\CategorytypeResource\Pages\EditCategorytype;
use App\Filament\Resources\CategorytypeResource\RelationManagers\CategorieRelationManager;
use App\Models\Categorytype;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Guava\FilamentModalRelationManagers\Actions\RelationManagerAction;

class CategorytypeResource extends Resource
{
    protected static ?string $model = Categorytype::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static string | \UnitEnum | null $navigationGroup = 'Map & Locations';
    protected static ?int $navigationSort = 2;


    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->unique(ignoreRecord: true)
                    ->required() // cannot empty
                    ->maxLength(80), // max char 255

                TextInput::make('machine_name')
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

                Checkbox::make('is_flat'),
                Checkbox::make('mapspecific'),

                TextInput::make('order')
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
                TextColumn::make('order')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                    TextColumn::make('name_de')
                    ->searchable()
                    ->sortable(),
                    TextColumn::make('name_fr')
                    ->searchable()
                    ->sortable(),
                IconColumn::make('is_flat')
                    ->boolean()
                    ->sortable(),
                IconColumn::make('mapspecific')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->sortable(),
                TextColumn::make('categorie_count')->counts('categorie'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                RelationManagerAction::make('categorie-relation-manager')
                    ->label('Categories')
                    ->relationManager(CategorieRelationManager::make()),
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
            CategorieRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCategorytypes::route('/'),
            'create' => CreateCategorytype::route('/create'),
            'edit' => EditCategorytype::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
