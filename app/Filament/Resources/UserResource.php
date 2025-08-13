<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use App\Models\Department;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Hash;
use App\Enums\UserStatusEnum;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

use Filament\Navigation\NavigationItem;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\CreateRecord;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $modelLabel = 'Users';
    protected static ?int $navigationSort = 0;
    protected static ?string $navigationGroup = 'System & User Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('👤 User Information')
                    ->description('Enter basic details for the new user')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Username')
                                ->placeholder('Enter username')
                                ->required()
                                ->maxLength(255),

                            Forms\Components\TextInput::make('full_name')
                                ->label('Full Name')
                                ->placeholder('Enter full name')
                                ->required(),

                            Forms\Components\TextInput::make('email')
                                ->label('Email Address')
                                ->email()
                                ->placeholder('Enter email')
                                ->required()
                                ->maxLength(255),

                            Forms\Components\TextInput::make('password')
                                ->label('Password')
                                ->password()
                                ->placeholder('Enter password')
                                ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                                ->dehydrated(fn($state) => filled($state))
                                ->required(fn($context): bool => $context === 'create')
                                ->maxLength(255),
                        ]),
                    ]),

                Forms\Components\Section::make('🏢 Role & Department')
                    ->description('Assign roles and department')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\Select::make('Roles')
                                ->label('Roles')
                                ->multiple()
                                ->relationship('roles', 'name', fn(Builder $query) =>
                                    auth()->user()->hasRole('Admin') ? null : $query->where('name', '!=', 'Admin')
                                )
                                ->preload()
                                ->placeholder('Select roles'),

                            Forms\Components\Select::make('department_id')
                                ->label('Department')
                                ->relationship('department', 'name')
                                ->placeholder('Select department')
                                ->required(),
                        ]),
                    ]),

                Forms\Components\Section::make('⚙️ Status')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Account Status')
                            ->options([
                                'active' => UserStatusEnum::ACTIVE->value,
                                'inactive' => UserStatusEnum::INACTIVE->value,
                            ])
                            ->default('active')
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('roles.name')
                    ->label('Roles')
                    ->searchable(),
                Tables\Columns\TextColumn::make('department.name'),
                 Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->color(fn ($state) => match ($state) {
                        'active' => 'success',   
                        'inactive' => 'warning',    
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    ExportBulkAction::make(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getNavigationItems(): array
    {
        return [
            NavigationItem::make('Users')
                ->icon('heroicon-o-Users')
                ->group('System & User Management')
                ->sort(0)
                ->items([
                    NavigationItem::make('Create User')
                        ->icon('heroicon-o-plus')
                        ->url(static::getUrl('create'))
                        ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.users.create')),
                ])
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.users.index')),
        ];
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
    public static function getEloquentQuery(): Builder {
        return auth()->user()->hasRole('Admin') ? parent::getEloquentQuery()
            : parent::getEloquentQuery()->whereHas(
                'roles',fn(Builder $query)=>$query->where('name','!=','Admin')
            );
    }
}
