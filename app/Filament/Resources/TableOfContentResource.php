<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TableOfContentResource\Pages;
use App\Filament\Resources\TableOfContentResource\RelationManagers;
use App\Models\TableOfContent;
use App\Models\Document;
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
use Illuminate\Support\Facades\Storage;

class TableOfContentResource extends Resource
{
    protected static ?string $model = TableOfContent::class;

    protected static ?string $navigationIcon = 'heroicon-o-list-bullet';
    protected static ?int $navigationSort = 4;
    protected static ?string $navigationGroup = 'Document Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\Select::make('document_id')
                        ->label('Document')
                        ->placeholder('Select a document...')
                        ->searchable()
                        ->relationship('document', 'title')
                        ->required(),

                    Forms\Components\TextInput::make('section_title')
                        ->label('Section Title')
                        ->placeholder('Enter section title...')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('page_number')
                        ->label('Page Number')
                        ->placeholder('e.g. 12')
                        ->numeric()
                        ->required(),
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('document.title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('section_title')->sortable()->limit(50),
                Tables\Columns\TextColumn::make('page_number')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated()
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
            NavigationItem::make('Table Of Content')
                ->icon('heroicon-o-list-bullet')
                ->group('Document Management')
                ->sort(4)
                ->items([
                    NavigationItem::make('Create TableOfContent')
                        ->icon('heroicon-o-plus')
                        ->url(static::getUrl('create'))
                        ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.table-of-contents.create')),
                ])
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.table-of-contents.index')),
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
            'index' => Pages\ListTableOfContents::route('/'),
            'create' => Pages\CreateTableOfContent::route('/create'),
            'edit' => Pages\EditTableOfContent::route('/{record}/edit'),
        ];
    }
}
