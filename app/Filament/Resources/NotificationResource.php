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
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\Select::make('user_id')
                        ->label('Người nhận')
                        ->relationship('user', 'full_name')
                        ->required(),

                    Forms\Components\Select::make('type')
                        ->label('Loại')
                        ->options([
                            'expired' => LoanTypeEnum::EXPIRED->value,
                            'borrowed' => LoanTypeEnum::BORROWED->value,
                            'returned' => LoanTypeEnum::RETURNED->value,
                        ])
                        ->required(),

                    Forms\Components\Textarea::make('content')
                        ->label('Nội dung')
                        ->rows(3)
                        ->required(),

                    Forms\Components\DateTimePicker::make('sent_at')
                        ->label('Thời gian gửi')
                        ->required(),

                    Forms\Components\Select::make('is_read')
                        ->label('Đã đọc')
                        ->options([
                            0 => 'Chưa đọc',
                            1 => 'Đã đọc',
                        ])
                        ->required(),
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.full_name'),
                Tables\Columns\BadgeColumn::make('type')
                    ->colors([
                        'expired' => 'warning',
                        'returned' => 'success',
                        'borrowed' => 'borrowed'
                    ]),
                Tables\Columns\TextColumn::make('content')->limit(50),
                Tables\Columns\TextColumn::make('sent_at')->since(),
                Tables\Columns\IconColumn::make('is_read')
                    ->boolean(),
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
