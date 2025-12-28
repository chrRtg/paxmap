<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PdlocationResource\Pages;
use App\Filament\Resources\PdlocationResource\RelationManagers;
use App\Models\Pdlocation;
use Filament\Forms;
use Filament\Forms\Components\Card;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Grid;
use Carbon\Carbon;

class PdlocationResource extends Resource
{
    protected static ?string $model = Pdlocation::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static ?string $navigationGroup = 'Map & Locations';
    protected static ?int $navigationSort = -99; // force first position for element and navgroup

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(6)
                    ->schema([
                        Grid::make()
                            ->schema(self::primary())
                            ->columnSpan(4)
                            ->columns(1),

                        Card::make('Info')
                            ->schema(self::sidebar())
                            ->columnSpan(2)
                            ->columns(1),
                    ]),
            ]);
    }

    protected static function primary(): array
    {
        return [
            Forms\Components\Select::make('Category')
                ->relationship('categorie', 'name')
                ->searchable(),
            Forms\Components\Select::make('Map')
                ->relationship('map', 'name'),
            Forms\Components\TextInput::make('lat')
                ->numeric()
                ->step(.5),
            Forms\Components\TextInput::make('lon')
                ->numeric()
                ->step(.5),
        ];
    }

    protected static function sidebar(): array
    {
        return [
            Forms\Components\Select::make('User')
                ->relationship('user', 'name')
                ->disabled(),
            Forms\Components\DateTimePicker::make('created_at')
                ->disabled(),
        ];
    }


    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->paginated([50, 100, 250])
            ->columns([
                Tables\Columns\TextColumn::make('map.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TagsColumn::make('categorie.name')
                    ->searchable()
                    ->sortable()
                    ->label(__('Categories')),
                // Tables\Columns\TextColumn::make('email'),
                Tables\Columns\TextColumn::make('lat')
                    ->label('Latitude')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('lon')
                    ->label('Longitude')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TagsColumn::make('user.name')
                    ->searchable()
                    ->sortable()
                    ->label(__('User')),
                Tables\Columns\TextColumn::make('created_at')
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
                            Forms\Components\DatePicker::make('created_from')
                                ->label('Created after'),
                            Forms\Components\DatePicker::make('created_until')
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
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListPdlocations::route('/'),
            'create' => Pages\CreatePdlocation::route('/create'),
            'edit' => Pages\EditPdlocation::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
