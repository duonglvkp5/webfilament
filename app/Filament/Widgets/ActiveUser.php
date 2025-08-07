<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use App\Models\User;

class ActiveUser extends BaseWidget
{
    protected int|string|array $columnSpan = 'full';
    protected static ?string $heading = '👤 Người dùng hoạt động gần đây';
    protected static ?int $sort = 5;
    public function table(Table $table): Table
    {
        return $table
            ->query(
                User::orderByDesc('updated_at')->take(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Tên đầy đủ'), // Optional: cho phép tìm kiếm
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Cập nhật gần nhất')
                    ->dateTime('d/m/Y H:i'),
            ])->paginated(false);
    }
}
