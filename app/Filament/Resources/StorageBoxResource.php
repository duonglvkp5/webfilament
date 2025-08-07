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

class StorageBoxResource extends Resource
{
    protected static ?string $model = StorageBox::class;

    protected static ?string $navigationIcon = 'heroicon-o-archive-box';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationGroup = 'Storage Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\Select::make('shelf_id')
                        ->label('Giá / Kệ')
                        ->relationship('shelf', 'label')
                        ->required(),

                    Forms\Components\TextInput::make('box_code')
                        ->label('Mã hộp')
                        ->required(),

                    Forms\Components\TextInput::make('box_type')
                        ->label('Loại hộp')
                        ->required(),

                    Forms\Components\TextInput::make('document_count')
                        ->label('Số hồ sơ')
                        ->numeric()
                        ->nullable(),

                    Forms\Components\TextInput::make('page_count')
                        ->label('Số trang')
                        ->numeric()
                        ->nullable(),
                ])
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
            ->defaultSort('box_code')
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
            'index' => Pages\ListStorageBoxes::route('/'),
            'create' => Pages\CreateStorageBox::route('/create'),
            'edit' => Pages\EditStorageBox::route('/{record}/edit'),
        ];
    }
}
