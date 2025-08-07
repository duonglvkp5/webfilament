<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BorrowedItemResource\Pages;
use App\Filament\Resources\BorrowedItemResource\RelationManagers;
use App\Models\BorrowedItem;
use App\Models\LoanTransaction;
use App\Models\Document;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class BorrowedItemResource extends Resource
{
    protected static ?string $model = BorrowedItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationGroup = 'Loan/Circulation Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\Select::make('loan_id')
                        ->label('Phiên mượn')
                        ->relationship('loanTransaction', 'id')
                        ->required(),

                    Forms\Components\Select::make('document_id')
                        ->label('Tài liệu')
                        ->relationship('document', 'title')
                        ->required(),

                    Forms\Components\TextInput::make('condition_before')
                        ->label('Tình trạng trước')
                        ->nullable(),

                    Forms\Components\TextInput::make('condition_after')
                        ->label('Tình trạng sau')
                        ->nullable(),
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([
                Tables\Columns\TextColumn::make('loanTransaction.id')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('document.title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('condition_before')->sortable(),
                Tables\Columns\TextColumn::make('condition_after')->sortable(),
            ])
            ->defaultSort('loan_id')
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
            'index' => Pages\ListBorrowedItems::route('/'),
            'create' => Pages\CreateBorrowedItem::route('/create'),
            'edit' => Pages\EditBorrowedItem::route('/{record}/edit'),
        ];
    }
}
