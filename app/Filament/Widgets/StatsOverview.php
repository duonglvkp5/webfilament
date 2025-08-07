<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Document;
use App\Models\BorrowedItem;
use App\Models\User;
use App\Models\Notification;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 2;

    protected static ?string $pollingInterval = '15s';

    protected static bool $isLazy = true;
    
    protected function getStats(): array
    {
        return [
            // Stat::make('Total Documents', Document::count())
            Stat::make('📄 Tổng số văn bản', Document::count())
                ->description('Tính từ trước đến nay')
                ->chart([7, 20, 15, 18, 21, 30, 25]) // Giả lập dữ liệu
                ->color('primary'),
            Stat::make('👤 Tổng số người dùng', User::count())
                ->description('Bao gồm cả quản trị viên')
                ->chart([5, 10, 15, 22, 30, 38, 45])
                ->color('success'),
            
            Stat::make('⌛ Số văn bản quá hạn mượn', BorrowedItem::count())
                ->description('Chưa trả và quá hạn')
                ->chart([7, 20, 15, 18, 21, 30, 25]) // Giả lập dữ liệu
                ->color('danger'),
            Stat::make('🔔 Thông báo chưa đọc', Notification::where('is_read', true)->count())
                ->description('Dành cho người dùng')
                ->chart([2, 4, 6, 3, 5, 7, 6])
                ->color('info'),    
        ];
    }
}
