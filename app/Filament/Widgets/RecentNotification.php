<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use App\Models\Notification;

class RecentNotification extends BaseWidget
{
    protected static ?string $heading = '🔔 Thông báo mới nhất';
    protected int|string|array $columnSpan = 'full';
    protected static ?int $sort = 6;
    public function table(Table $table): Table
    {
        return $table
            ->query(
                Notification::query()
                    ->latest('sent_at')
                    ->with('user') // Giả sử có quan hệ user()
                    ->take(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('user.full_name')
                    ->label('Người dùng')
                    ->sortable(),

                Tables\Columns\TextColumn::make('sent_at')
                    ->label('Thời gian gửi')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('content')
                    ->label('Nội dung')
                    ->limit(50),

                // Tables\Columns\BadgeColumn::make('type')
                //     ->label('Loại')
                //     ->colors([
                //         'expired' => 'danger',
                //         'borrowed' => 'warning',
                //         'returned' => 'success',
                //     ])
                //     ->formatStateUsing(fn ($state) => match ($state) {
                //         'expired' => 'Hết hạn',
                //         'borrowed' => 'Đã mượn',
                //         'returned' => 'Đã trả',
                //         default => 'Thông báo',
                //     }),

                Tables\Columns\BadgeColumn::make('is_read')
                    ->label('Trạng thái')
                    ->colors([
                        '0' => 'primary',
                        '1' => 'gray',
                    ])
                    ->formatStateUsing(fn ($state) => $state ? 'Đã đọc' : 'Chưa đọc'),
            ])->paginated(false);
    }
}
