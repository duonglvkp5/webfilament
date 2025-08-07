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

class TableOfContentResource extends Resource
{
    protected static ?string $model = TableOfContent::class;

    protected static ?string $navigationIcon = 'heroicon-o-list-bullet';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationGroup = 'Document Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\Select::make('document_id')
                        ->label('Tài liệu')
                        ->relationship('document', 'title')
                        ->required(),

                    Forms\Components\TextInput::make('section_title')
                        ->label('Tiêu đề mục')
                        ->required(),

                    Forms\Components\TextInput::make('page_number')
                        ->label('Trang')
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
            ->defaultSort('page_number')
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
