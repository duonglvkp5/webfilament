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

use Filament\Navigation\NavigationItem;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\CreateRecord;

class DocumentNumberResource extends Resource
{
    protected static ?string $model = DocumentNumber::class;

    protected static ?string $navigationIcon = 'heroicon-o-finger-print';
    protected static ?string $navigationLabel = 'DocumentNumber';

    protected static ?int $navigationSort = 1;
    protected static ?string $navigationGroup = 'Document Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('🔢 Document Number Details')
                    ->description('Define the code, rule, and creation time for this document number')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('number_code')
                                ->label('Document Number Code')
                                ->placeholder('e.g. DOC-2025-001')
                                ->helperText('Enter a unique code for the document.')
                                ->required()
                                ->unique(),

                            Forms\Components\Select::make('numbering_rule_id')
                                ->label('Numbering Rule')
                                ->relationship('numberingRule', 'rule_name')
                                ->searchable()
                                ->placeholder('Select a numbering rule')
                                ->helperText('Choose the rule that defines the numbering format.')
                                ->required(),

                            Forms\Components\DateTimePicker::make('created_at')
                                ->label('Created At')
                                ->placeholder('Pick the creation date and time')
                                ->helperText('Specify when this document number was generated.')
                                ->required(),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('number_code')
                    ->label('Number Code')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('numberingRule.rule_name')
                    ->label('Numbering Rule')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('generated_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('generated_at', 'desc')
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
            NavigationItem::make('Document Number')
                ->icon('heroicon-o-finger-print')
                ->group('Document Management')
                ->sort(1)
                ->items([
                    NavigationItem::make('Create DocumentNumber')
                        ->icon('heroicon-o-plus')
                        ->url(static::getUrl('create'))
                        ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.document-numbers.create')),
                ])
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.document-numbers.index')),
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
            'index' => Pages\ListDocumentNumbers::route('/'),
            'create' => Pages\CreateDocumentNumber::route('/create'),
            'edit' => Pages\EditDocumentNumber::route('/{record}/edit'),
        ];
    }
}
