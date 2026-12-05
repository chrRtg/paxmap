<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\CheckboxList;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Models\User;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-user';

    protected static string | \UnitEnum | null $navigationGroup = 'Users & Permissions';
    protected static ?int $navigationSort = -5; // force first position


    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->unique(ignoreRecord: true)
                    ->required() // cannot empty
                    ->maxLength(255), // max char 255

                TextInput::make('email')
                    ->unique(ignoreRecord: true)
                    ->required() // cannot empty
                    ->email() // email validation
                    ->maxLength(255), // max char 255

                TextInput::make('password')
                    ->required() // cannot empty
                    ->password() //  password text input
                    ->revealable() // hide show password
                    ->maxLength(255) // max char 255
                    ->visibleOn('create'), // show only on create, not update

                TextInput::make('discord_id')
                    ->label('Discord ID')
                    ->helperText('Links this account to the Discord login.')
                    ->unique(ignoreRecord: true)
                    ->regex('/^[0-9]{1,32}$/')
                    ->visibleOn('edit'),

                CheckboxList::make('roles')
                    ->label(__('Permission roles'))
                    ->columns(3)
                    ->relationship('roles', 'name'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->paginated([25, 50, 100, 'all'])
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('roles.name')
                    ->badge()
                    ->label(__('Roles'))
                    ->limitList(2),
                // Tables\Columns\TextColumn::make('email'),
                TextColumn::make('created_at')
                    ->sortable(),
                TextColumn::make('lastlogin')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('Role')
                    ->relationship('roles', 'name')
                    ->searchable()
                    ->preload()
                    ->label('Role'),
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
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
