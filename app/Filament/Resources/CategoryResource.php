<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Filament\Resources\CategoryResource\RelationManagers;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;


class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 3;
    protected static ?string $navigationGroup = 'Master Data';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Name')
                    ->required(),

                Forms\Components\TextInput::make('project_name')
                    ->label('ProjectName')
                    ->nullable(),

                Forms\Components\Select::make('work_area_id')
                    ->label('WorkAreaName')
                    ->relationship('workArea', 'name')
                    ->searchable()
                    ->required(),

                Forms\Components\Select::make('department_id')
                    ->label('DepartmentName')
                    ->relationship('department', 'name')
                    ->searchable()
                    ->required(),

                Forms\Components\Select::make('retention_policy_id')
                    ->label('RetentionPolicyType')
                    ->relationship('retentionPolicy', 'policy_type')
                    ->searchable()
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->extraAttributes(['class' => 'border-r border-red-500'])
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('project_name')
                    ->label('ProjectName')
                    ->extraAttributes(['class' => 'border-r border-red-500'])
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('workArea.name')
                    ->label('WorkAreaName')
                    ->extraAttributes(['class' => 'border-r border-red-500'])
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('department.name')
                    ->label('DepartmentName')
                    ->extraAttributes(['class' => 'border-r border-red-500'])
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('retentionPolicy.policy_type')
                    ->label('RetentionPolicyType')
                    ->sortable()
                    ->searchable(),
            ])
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
