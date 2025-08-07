<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Category;

class CategoryChart extends ChartWidget
{
    protected static ?string $heading = '🏆 Top danh mục có nhiều văn bản nhất';
    protected static ?int $sort = 3;
    protected function getData(): array
    {
        $categories = Category::withCount('documents') // assuming relation: Category hasMany Documents
            ->orderByDesc('documents_count')
            ->take(5)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Số văn bản',
                    'data' => $categories->pluck('documents_count')->toArray(),
                ],
            ],
            'labels' => $categories->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
