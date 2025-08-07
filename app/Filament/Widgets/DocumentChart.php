<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Document;

class DocumentChart extends ChartWidget
{
    protected static ?string $heading = '📄 Số lượng văn bản theo tháng';
    protected static ?int $sort = 3;
    protected function getData(): array
    {
        $data = Document::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->pluck('count', 'month');

        return [
            'datasets' => [
                [
                    'label' => 'Số văn bản',
                    'data' => $data->values(),
                ],
            ],
            'labels' => $data->keys()->map(fn($m) => "Tháng $m")->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
