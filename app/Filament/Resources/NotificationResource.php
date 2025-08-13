<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NotificationResource\Pages;
use App\Filament\Resources\NotificationResource\RelationManagers;
use App\Models\Notification;
use App\Models\User;
use App\Enums\LoanTypeEnum;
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

class NotificationResource extends Resource
{
    protected static ?string $model = Notification::class;

    protected static ?string $navigationIcon = 'heroicon-o-bell';
    protected static ?int $navigationSort = 4;
    protected static ?string $navigationGroup = 'System & User Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('📢 Notification Details')
                    ->description('Fill in the information to send a notification')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\Select::make('user_id')
                                ->label('Recipient')
                                ->relationship('user', 'full_name')
                                ->searchable()
                                ->placeholder('Select recipient')
                                ->required(),

                            Forms\Components\Select::make('type')
                                ->label('Type')
                                ->options([
                                    'expired' => LoanTypeEnum::EXPIRED->value,
                                    'borrowed' => LoanTypeEnum::BORROWED->value,
                                    'returned' => LoanTypeEnum::RETURNED->value,
                                ])
                                ->placeholder('Select type')
                                ->required(),

                            Forms\Components\DateTimePicker::make('sent_at')
                                ->label('Sending Time')
                                ->placeholder('Choose sending time')
                                ->required(),

                            Forms\Components\Select::make('is_read')
                                ->label('Read Status')
                                ->options([
                                    0 => 'Unread',
                                    1 => 'Read',
                                ])
                                ->default(0)
                                ->required(),
                        ]),

                        Forms\Components\Textarea::make('content')
                            ->label('Content')
                            ->placeholder('Enter notification content...')
                            ->rows(4)
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.full_name')
                    ->label('Sender')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('type')
                    ->label('Status')
                    ->color(fn ($state) => match ($state) {
                        'expired' => 'warning',   
                        'borrowed' => 'danger',    
                        'returned' => 'success',  
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('content')
                    ->label('Content')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->content)
                    ->searchable(),
                Tables\Columns\TextColumn::make('sent_at')
                    ->label('Sent')
                    ->since()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_read')
                    ->label('Read')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->alignCenter(),
            ])
            ->defaultSort('sent_at', 'desc')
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
            NavigationItem::make('Notification')
                ->icon('heroicon-o-bell')
                ->group('System & User Management')
                ->sort(4)
                ->items([
                    NavigationItem::make('Create Notification')
                        ->icon('heroicon-o-plus')
                        ->url(static::getUrl('create'))
                        ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.notifications.create')),
                ])
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.notifications.index')),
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
            'index' => Pages\ListNotifications::route('/'),
            'create' => Pages\CreateNotification::route('/create'),
            'edit' => Pages\EditNotification::route('/{record}/edit'),
        ];
    }
}
