<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ShelfResource\Pages;
use App\Filament\Resources\ShelfResource\RelationManagers;
use App\Models\Shelf;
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

class ShelfResource extends Resource
{
    protected static ?string $model = Shelf::class;

    protected static ?string $navigationIcon = 'heroicon-o-bars-4';
    protected static ?string $navigationLabel = 'Shelves';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationGroup = 'Storage Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('🗄️ Shelf Details')
                    ->description('Enter shelf information for warehouse organization')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\Select::make('warehouse_id')
                                ->label('Warehouse')
                                ->relationship('warehouse', 'name')
                                ->searchable()
                                ->placeholder('Select warehouse')
                                ->required(),

                            Forms\Components\TextInput::make('label')
                                ->label('Shelf Label')
                                ->placeholder('E.g. Shelf A1')
                                ->required(),

                            Forms\Components\TextInput::make('position')
                                ->label('Position')
                                ->placeholder('E.g. Row 3, Column 2')
                                ->required(),

                            Forms\Components\TextInput::make('capacity')
                                ->label('Capacity')
                                ->placeholder('Enter max capacity')
                                ->suffix('items')
                                ->numeric()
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
                Tables\Columns\TextColumn::make('warehouse.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('label')
                    ->sortable(),
                Tables\Columns\TextColumn::make('position')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('capacity')
                    ->searchable()
                    ->sortable(),
            ])
            ->paginated()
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
            NavigationItem::make('Shelves')
                ->icon('heroicon-o-bars-4')
                ->sort(2)
                ->group('Storage Management')
                ->items([
                    NavigationItem::make('Create Shelves')
                        ->icon('heroicon-o-plus')
                        ->url(static::getUrl('create'))
                        ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.shelves.create')),
                ])
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.shelves.index')),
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
            'index' => Pages\ListShelves::route('/'),
            'create' => Pages\CreateShelf::route('/create'),
            'edit' => Pages\EditShelf::route('/{record}/edit'),
        ];
    }
}
