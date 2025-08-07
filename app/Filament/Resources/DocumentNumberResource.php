<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DocumentNumberResource\Pages;
use App\Filament\Resources\DocumentNumberResource\RelationManagers;
use App\Models\DocumentNumber;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class DocumentNumberResource extends Resource
{
    protected static ?string $model = DocumentNumber::class;

    protected static ?string $navigationIcon = 'heroicon-o-finger-print';

    protected static ?int $navigationSort = 1;
    protected static ?string $navigationGroup = 'Document Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('number_code')
                    ->label('NumberCode')
                    ->required()
                    ->unique(),

                Forms\Components\Select::make('numbering_rule_id')
                    ->label('NumberingRuleName')
                    ->relationship('numberingRule', 'rule_name')
                    ->required(),

                Forms\Components\DateTimePicker::make('generated_at')
                    ->label('Created_At')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('number_code')->label('NumberCode'),
                Tables\Columns\TextColumn::make('numberingRule.rule_name')->label('NumberingRuleName'),
                Tables\Columns\TextColumn::make('generated_at')->label('Created_At')->dateTime(),
            ])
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDocumentNumbers::route('/'),
            'create' => Pages\CreateDocumentNumber::route('/create'),
            'edit' => Pages\EditDocumentNumber::route('/{record}/edit'),
        ];
    }
}
