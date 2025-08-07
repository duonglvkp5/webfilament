<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NumberingRuleResource\Pages;
use App\Filament\Resources\NumberingRuleResource\RelationManagers;
use App\Models\NumberingRule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class NumberingRuleResource extends Resource
{
    protected static ?string $model = NumberingRule::class;

    protected static ?string $navigationIcon = 'heroicon-o-hashtag';

    protected static ?int $navigationSort = 2;
    protected static ?string $navigationGroup = 'Master Data';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('rule_name')
                    ->required(),

                Forms\Components\TextInput::make('pattern')
                    ->required()
                    ->placeholder('{year}-{work_area}-{seq}'),

                Forms\Components\MarkdownEditor::make('description')
                    ->maxLength(1000)
                    ->nullable()
                    ->columnSpan('full'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('rule_name')->searchable(),
                Tables\Columns\TextColumn::make('pattern'),
                Tables\Columns\TextColumn::make('description')->limit(50),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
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
            'index' => Pages\ListNumberingRules::route('/'),
            'create' => Pages\CreateNumberingRule::route('/create'),
            'edit' => Pages\EditNumberingRule::route('/{record}/edit'),
        ];
    }
}
