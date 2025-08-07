<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StoredFileResource\Pages;
use App\Filament\Resources\StoredFileResource\RelationManagers;
use App\Models\StoredFile;
use App\Models\Document;
use App\Models\StorageBox;
use App\Enums\DocumentStatusEnum;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class StoredFileResource extends Resource
{
    protected static ?string $model = StoredFile::class;

    protected static ?string $navigationIcon = 'heroicon-o-paper-clip';
    protected static ?int $navigationSort = 2;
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

                    Forms\Components\Select::make('box_id')
                        ->label('Hộp lưu trữ')
                        ->relationship('box', 'box_code')
                        ->required(),

                    Forms\Components\Select::make('status')
                        ->label('Tình trạng')
                        ->options([
                            'available' => DocumentStatusEnum::AVAILABLE->value,
                            'BORROWED' => DocumentStatusEnum::BORROWED->value,
                            'LOST' => DocumentStatusEnum::LOST->value,
                        ])
                        ->required(),
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('document.title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('box.box_code')->searchable()->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'available' => 'success',
                        'borrowed' => 'warning',
                        'lost' => 'danger',
                    ])
            ])
            ->paginated()
            ->defaultSort('document_id')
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
            'index' => Pages\ListStoredFiles::route('/'),
            'create' => Pages\CreateStoredFile::route('/create'),
            'edit' => Pages\EditStoredFile::route('/{record}/edit'),
        ];
    }
}
