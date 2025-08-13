<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StorageBoxResource\Pages;
use App\Filament\Resources\StorageBoxResource\RelationManagers;
use App\Models\StorageBox;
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

class StorageBoxResource extends Resource
{
    protected static ?string $model = StorageBox::class;

    protected static ?string $navigationIcon = 'heroicon-o-archive-box';
    protected static ?string $navigationLabel = 'StorageBox';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationGroup = 'Storage Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('📦 Box Information')
                    ->description('Fill in the details of the storage box')
                    ->schema([
                        Forms\Components\Grid::make()
                            ->columns([
                                'default' => 1,
                                'md' => 2,
                                'xl' => 3,
                            ])
                            ->schema([
                                Forms\Components\Select::make('shelf_id')
                                    ->label('Shelf')
                                    ->relationship('shelf', 'label')
                                    ->searchable()
                                    ->placeholder('Select shelf')
                                    ->required(),

                                Forms\Components\TextInput::make('box_code')
                                    ->label('Box Code')
                                    ->placeholder('E.g. BX-001')
                                    ->required(),

                                Forms\Components\TextInput::make('box_type')
                                    ->label('Box Type')
                                    ->placeholder('E.g. Archive, Legal')
                                    ->required(),

                                Forms\Components\TextInput::make('document_count')
                                    ->label('Document Count')
                                    ->placeholder('Number of documents')
                                    ->numeric()
                                    ->suffix('docs')
                                    ->nullable(),

                                Forms\Components\TextInput::make('page_count')
                                    ->label('Page Count')
                                    ->placeholder('Total pages')
                                    ->numeric()
                                    ->suffix('pages')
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
                Tables\Columns\TextColumn::make('shelf.label')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('box_code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('box_type'),
                Tables\Columns\TextColumn::make('document_count'),
                Tables\Columns\TextColumn::make('page_count'),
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
            NavigationItem::make('Storage Box')
                ->icon('heroicon-o-archive-box')
                ->group('Storage Management')
                ->sort(3)
                ->items([
                    NavigationItem::make('Create StorageBox')
                        ->icon('heroicon-o-plus')
                        ->url(static::getUrl('create'))
                        ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.storage-boxes.create')),
                ])
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.storage-boxes.index')),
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
            'index' => Pages\ListStorageBoxes::route('/'),
            'create' => Pages\CreateStorageBox::route('/create'),
            'edit' => Pages\EditStorageBox::route('/{record}/edit'),
        ];
    }
}
