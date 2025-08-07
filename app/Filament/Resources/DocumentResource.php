<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DocumentResource\Pages;
use App\Filament\Resources\DocumentResource\RelationManagers;
use App\Models\Document;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class DocumentResource extends Resource
{
    protected static ?string $model = Document::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 0;
    protected static ?string $navigationGroup = 'Document Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Title')
                    ->required(),

                Forms\Components\MarkdownEditor::make('description')
                    ->label('Description')
                    ->nullable()
                    ->columnSpan('full'),

                Forms\Components\Select::make('category_id')
                    ->label('CategoryName')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->required(),

                Forms\Components\Select::make('retention_policy_id')
                    ->label('RetentionPolicyType')
                    ->relationship('retentionPolicy', 'policy_type')
                    ->searchable()
                    ->nullable(),

                Forms\Components\Select::make('document_number_id')
                    ->label('DocumentNumberCode')
                    ->relationship('documentNumber', 'number_code')
                    ->searchable()
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Title'),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('CategoryName'),
                Tables\Columns\TextColumn::make('retentionPolicy.policy_type')
                    ->label('RêtntionPolicyType'),
                Tables\Columns\TextColumn::make('documentNumber.number_code')
                    ->label('NumberCode'),
                Tables\Columns\TextColumn::make('created_at')
                    ->date()
                    ->label('Create_At'),
            ])
            ->paginated()
            ->defaultSort('title')     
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
            'index' => Pages\ListDocuments::route('/'),
            'create' => Pages\CreateDocument::route('/create'),
            'edit' => Pages\EditDocument::route('/{record}/edit'),
        ];
    }
}
