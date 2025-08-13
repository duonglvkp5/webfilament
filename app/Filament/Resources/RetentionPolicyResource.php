<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RetentionPolicyResource\Pages;
use App\Filament\Resources\RetentionPolicyResource\RelationManagers;
use App\Models\RetentionPolicy;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Enums\RetentionPolicyEnum;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use Filament\Navigation\NavigationItem;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\CreateRecord;

class RetentionPolicyResource extends Resource
{
    protected static ?string $model = RetentionPolicy::class;

    protected static ?string $navigationIcon = 'heroicon-o-archive-box';
    protected static ?string $navigationLabel = 'RetentionPolicy';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationGroup = 'Master Data';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('🛡️ Retention Policy Details')
                    ->description('Define the duration, expiration date, and type of retention policy')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('duration')
                                ->label('Duration')
                                ->placeholder('Enter duration in days')
                                ->numeric()
                                ->required(),

                            Forms\Components\DatePicker::make('expiration_date')
                                ->label('Expiration Date')
                                ->placeholder('Select expiration date')
                                ->nullable(),

                            Forms\Components\Select::make('policy_type')
                                ->label('Policy Type')
                                ->options([
                                    'short_term' => RetentionPolicyEnum::SHORTTERM->value,
                                    'long_term' => RetentionPolicyEnum::LONGTERM->value,
                                ])
                                ->placeholder('Select policy type')
                                ->required(),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('duration')
                    ->label('Duration (days)')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('expiration_date')
                    ->label('Expiration Date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('policy_type')
                    ->label('Policy Type')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'short_term' => 'Short Term',
                        'long_term' => 'Long Term',
                        default => ucfirst($state),
                    })
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'short_term' => 'warning',
                        'long_term' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('policy_type')
                    ->label('Filter by Policy Type')
                    ->options([
                        'short_term' => 'Short Term',
                        'long_term' => 'Long Term',
                    ]),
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
            NavigationItem::make('Retention Policy')
                ->icon('heroicon-o-archive-box')
                ->group('Master Data')
                ->sort(1)
                ->items([
                    NavigationItem::make('Create RetentionPolicy')
                        ->icon('heroicon-o-plus')
                        ->url(static::getUrl('create'))
                        ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.retention-policies.create')),
                ])
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.retention-policies.index')),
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
            'index' => Pages\ListRetentionPolicies::route('/'),
            'create' => Pages\CreateRetentionPolicy::route('/create'),
            'edit' => Pages\EditRetentionPolicy::route('/{record}/edit'),
        ];
    }
}
