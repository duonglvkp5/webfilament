<?php

namespace App\Filament\Widgets;

use App\Models\Document;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentDocument extends BaseWidget
{
    protected static ?string $heading = '📄 Văn bản mới được thêm';
    protected static ?int $sort = 4;
    public function table(Table $table): Table
    {
        return $table
            ->query(
                Document::query()->latest()->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Tiêu đề'),
                Tables\Columns\TextColumn::make('created_at')->label('Ngày thêm')->dateTime('d/m/Y H:i'),
            ])->paginated(false);
    }
}
