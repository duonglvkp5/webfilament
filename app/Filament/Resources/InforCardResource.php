<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InforCardResource\Pages;
use App\Filament\Resources\InforCardResource\RelationManagers;
use App\Models\InforCard;
use App\Models\Document;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class InforCardResource extends Resource
{
    protected static ?string $model = InforCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';
    protected static ?int $navigationSort = 4;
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

                    Forms\Components\Select::make('created_by')
                        ->label('Người tạo')
                        ->relationship('user', 'full_name')
                        ->required(),

                    Forms\Components\Textarea::make('summary')
                        ->label('Tóm tắt')
                        ->rows(3),

                    Forms\Components\TextInput::make('keywords')
                        ->label('Từ khóa')
                        ->nullable(),
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('document.title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('user.full_name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('summary')->sortable()->limit(50),
                Tables\Columns\TextColumn::make('keywords')->sortable()->limit(30),
            ])
            ->defaultSort('document_id')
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
            'index' => Pages\ListInforCards::route('/'),
            'create' => Pages\CreateInforCard::route('/create'),
            'edit' => Pages\EditInforCard::route('/{record}/edit'),
        ];
    }
}
