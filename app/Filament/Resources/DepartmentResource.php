<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DepartmentResource\Pages;
use App\Filament\Resources\DepartmentResource\RelationManagers;
use App\Models\Department;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

use Filament\Navigation\NavigationItem;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\CreateRecord;

class DepartmentResource extends Resource
{
    protected static ?string $model = Department::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationGroup = 'System & User Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('🏢 Department Information')
                    ->description('Enter details to create a new department')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Department Name')
                                ->placeholder('E.g. Human Resources')
                                ->required(),

                            Forms\Components\TextInput::make('code')
                                ->label('Department Code')
                                ->placeholder('E.g. HR001')
                                ->required()
                                ->unique(),

                            Forms\Components\TextInput::make('location')
                                ->label('Location')
                                ->placeholder('E.g. Building A, Floor 3')
                                ->nullable(),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('DepartmentName')
                    ->searchable(),
                Tables\Columns\TextColumn::make('code')
                    ->label('DepartmentCode')
                    ->searchable(),
                Tables\Columns\TextColumn::make('location')
                    ->label('Location')
                    ->searchable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            NavigationItem::make('Departments')
                ->icon('heroicon-o-rectangle-stack')
                ->group('System & User Management')
                ->sort(3)
                ->items([
                    NavigationItem::make('Create Department')
                        ->icon('heroicon-o-plus')
                        ->url(static::getUrl('create'))
                        ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.departments.create')),
                ])
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.departments.index')),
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
            'index' => Pages\ListDepartments::route('/'),
            'create' => Pages\CreateDepartment::route('/create'),
            'edit' => Pages\EditDepartment::route('/{record}/edit'),
        ];
    }
}
