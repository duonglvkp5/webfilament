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

use Filament\Navigation\NavigationItem;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\CreateRecord;

class NumberingRuleResource extends Resource
{
    protected static ?string $model = NumberingRule::class;

    protected static ?string $navigationIcon = 'heroicon-o-hashtag';
    protected static ?string $navigationLabel = 'Numbering Rule';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationGroup = 'Master Data';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('🔢 Numbering Rule Details')
                    ->description('Define the structure and description of your numbering rule')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('rule_name')
                                ->label('Rule Name')
                                ->placeholder('Enter rule name')
                                ->required(),

                            Forms\Components\TextInput::make('pattern')
                                ->label('Pattern')
                                ->placeholder('{year}-{work_area}-{seq}')
                                ->required(),
                        ]),

                        Forms\Components\MarkdownEditor::make('description')
                            ->label('Description')
                            ->placeholder('Describe the purpose or logic of this rule...')
                            ->maxLength(1000)
                            ->nullable()
                            ->columnSpan('full'),
        ]),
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
            ->defaultSort('created_at', 'desc')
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

    public static function getNavigationItems(): array
    {
        return [
            NavigationItem::make('Numbering Rule')
                ->icon('heroicon-o-hashtag')
                ->group('Master Data')
                ->sort(2)
                ->items([
                    NavigationItem::make('Create NumberingRule')
                        ->icon('heroicon-o-plus')
                        ->url(static::getUrl('create'))
                        ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.numbering-rules.create')),
                ])
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.numbering-rules.index')),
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
            'index' => Pages\ListNumberingRules::route('/'),
            'create' => Pages\CreateNumberingRule::route('/create'),
            'edit' => Pages\EditNumberingRule::route('/{record}/edit'),
        ];
    }
}
