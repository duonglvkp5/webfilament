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

use Filament\Navigation\NavigationItem;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\CreateRecord;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Category';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationGroup = 'Master Data';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('📁 Category Information')
                    ->description('Fill in the details to create a new category')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Name')
                                ->required(),

                            Forms\Components\TextInput::make('project_name')
                                ->label('Project Name')
                                ->nullable(),

                            Forms\Components\Select::make('work_area_id')
                                ->label('Work Area')
                                ->relationship('workArea', 'name')
                                ->searchable()
                                ->required(),

                            Forms\Components\Select::make('department_id')
                                ->label('Department')
                                ->relationship('department', 'name')
                                ->searchable()
                                ->required(),

                            Forms\Components\Select::make('retention_policy_id')
                                ->label('Retention Policy')
                                ->relationship('retentionPolicy', 'policy_type')
                                ->searchable()
                                ->nullable(),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('project_name')
                    ->label('ProjectName')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('workArea.name')
                    ->label('WorkAreaName')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('department.name')
                    ->label('DepartmentName')
                    ->extraAttributes(['class' => 'border-r border-red-500'])
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('retentionPolicy.policy_type')
                    ->label('RetentionPolicyType')
                    ->color(fn ($state) => match ($state) {
                        'short_term' => 'warning',
                        'long_term' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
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
            NavigationItem::make('Category')
                ->icon('heroicon-o-rectangle-stack')
                ->group('Master Data')
                ->sort(3)
                ->items([
                    NavigationItem::make('Create Category')
                        ->icon('heroicon-o-plus')
                        ->url(static::getUrl('create'))
                        ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.categories.create')),
                ])
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.categories.index')),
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
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
