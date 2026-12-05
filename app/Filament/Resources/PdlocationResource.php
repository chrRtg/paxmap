<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\PdlocationResource\Pages\ListPdlocations;
use App\Filament\Resources\PdlocationResource\Pages\CreatePdlocation;
use App\Filament\Resources\PdlocationResource\Pages\EditPdlocation;
use App\Models\Pdlocation;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class PdlocationResource extends Resource
{
    protected static ?string $model = Pdlocation::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-map-pin';
    protected static string | \UnitEnum | null $navigationGroup = 'Map & Locations';
    protected static ?int $navigationSort = -99; // force first position for element and navgroup

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(6)
                    ->columnSpanFull()
                    ->schema([
                        Grid::make()
                            ->schema(self::primary())
                            ->columnSpan(4)
                            ->columns(1),

                        Section::make('Info')
                            ->schema(self::sidebar())
                            ->columnSpan(2)
                            ->columns(1),
                    ]),
            ]);
    }

    protected static function primary(): array
    {
        return [
            Select::make('Category')
                ->relationship('categorie', 'name')
                ->searchable(),
            Select::make('Map')
                ->relationship('map', 'name'),
            TextInput::make('lat')
                ->numeric()
                ->step(.5),
            TextInput::make('lon')
                ->numeric()
                ->step(.5),
        ];
    }

    protected static function sidebar(): array
    {
        return [
            Select::make('User')
                ->relationship('user', 'name')
                ->disabled(),
            DateTimePicker::make('created_at')
                ->disabled(),
        ];
    }


    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->paginated([50, 100, 250])
            ->columns([
                TextColumn::make('map.name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('categorie.name')
                    ->badge()
                    ->searchable()
                    ->sortable()
                    ->label(__('Categories')),
                // Tables\Columns\TextColumn::make('email'),
                TextColumn::make('lat')
                    ->label('Latitude')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('lon')
                    ->label('Longitude')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('user.name')
                    ->badge()
                    ->searchable()
                    ->sortable()
                    ->label(__('User')),
                TextColumn::make('created_at')
                    ->sortable(),
            ])->filters([
                    SelectFilter::make('Map')
                        ->relationship('map', 'name')
                        ->preload()
                        ->label('Map'),
                    SelectFilter::make('Categorie')
                        ->relationship('categorie', 'name')
                        ->searchable()
                        ->preload()
                        ->label('Category'),
                    SelectFilter::make('User')
                        ->relationship('user', 'name')
                        ->searchable()
                        ->preload()
                        ->label('User'),
                    Filter::make('created_at')
                        ->form([
                            DatePicker::make('created_from')
                                ->label('Created after'),
                            DatePicker::make('created_until')
                                ->label('Created before'),
                        ])
                        ->query(function (Builder $query, array $data): Builder {
                            return $query
                                ->when(
                                    $data['created_from'],
                                    fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                                )
                                ->when(
                                    $data['created_until'],
                                    fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                                );
                        })
                        ->indicateUsing(function (array $data): array {
                            $indicators = [];
                            if ($data['created_from'] ?? null) {
                                $indicators['created_from'] = 'Created after ' . Carbon::parse($data['created_from'])->toFormattedDateString();
                            }
                            if ($data['created_until'] ?? null) {
                                $indicators['created_until'] = 'Created before ' . Carbon::parse($data['created_until'])->toFormattedDateString();
                            }
                            return $indicators;
                        })
                ])
            ->recordActions([
                EditAction::make(),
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
            'index' => ListPdlocations::route('/'),
            'create' => CreatePdlocation::route('/create'),
            'edit' => EditPdlocation::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
