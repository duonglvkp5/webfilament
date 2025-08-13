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

use Filament\Navigation\NavigationItem;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Storage;

class InforCardResource extends Resource
{
    protected static ?string $model = InforCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';
    protected static ?int $navigationSort = 5;
    protected static ?string $navigationGroup = 'Document Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('📄 Document Info')
                    ->description('Basic information about the document')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\Select::make('document_id')
                                ->label('Document')
                                ->relationship('document', 'title')
                                ->searchable()
                                ->placeholder('Select a document')
                                ->required(),

                            Forms\Components\Select::make('created_by')
                                ->label('Created By')
                                ->relationship('user', 'full_name')
                                ->searchable()
                                ->placeholder('Select a user')
                                ->required(),
                        ]),
                    ]),
                Forms\Components\Section::make('📝 Metadata')
                    ->description('Additional details for classification and search')
                    ->schema([
                        Forms\Components\Textarea::make('summary')
                            ->label('Summary')
                            ->placeholder('Enter a brief summary...')
                            ->rows(4),

                        Forms\Components\TextInput::make('keywords')
                            ->label('Keywords')
                            ->placeholder('Enter keywords separated by commas')
                            ->nullable()
                            ->maxLength(255),
                    ]),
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
            ->defaultSort('created_at', 'desc')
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
    public static function getNavigationItems(): array
    {
        return [
            NavigationItem::make('Infor Card')
                ->icon('heroicon-o-identification')
                ->group('Document Management')
                ->sort(5)
                ->items([
                    NavigationItem::make('Create InforCard')
                        ->icon('heroicon-o-plus')
                        ->url(static::getUrl('create'))
                        ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.infor-cards.create')),
                ])
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.infor-cards.index')),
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
            'index' => Pages\ListInforCards::route('/'),
            'create' => Pages\CreateInforCard::route('/create'),
            'edit' => Pages\EditInforCard::route('/{record}/edit'),
        ];
    }
}
