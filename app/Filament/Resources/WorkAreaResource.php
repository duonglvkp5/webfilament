<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WorkAreaResource\Pages;
use App\Filament\Resources\WorkAreaResource\RelationManagers;
use App\Models\WorkArea;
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

class WorkAreaResource extends Resource
{
    protected static ?string $model = WorkArea::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationLabel = 'WorkArea';
    protected static ?int $navigationSort = 0;
    protected static ?string $navigationGroup = 'Master Data';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('🏗️ Work Area Details')
                    ->description('Enter the name and code for the new work area')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Work Area Name')
                                ->placeholder('Enter name')
                                ->required(),

                            Forms\Components\TextInput::make('code')
                                ->label('Work Area Code')
                                ->placeholder('Enter unique code')
                                ->required()
                                ->unique(),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('code')
                    ->searchable(),
            ])
            ->defaultSort('created_at', 'desc')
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
            NavigationItem::make('Work Area')
                ->icon('heroicon-o-briefcase')
                ->group('Master Data')
                ->sort(0)
                ->items([
                    NavigationItem::make('Create WorkArea')
                        ->icon('heroicon-o-plus')
                        ->url(static::getUrl('create'))
                        ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.work-areas.create')),
                ])
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.work-areas.index')),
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
            'index' => Pages\ListWorkAreas::route('/'),
            'create' => Pages\CreateWorkArea::route('/create'),
            'edit' => Pages\EditWorkArea::route('/{record}/edit'),
        ];
    }
}
