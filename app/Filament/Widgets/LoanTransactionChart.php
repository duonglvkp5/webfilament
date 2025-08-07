<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\LoanTransaction;

class LoanTransactionChart extends ChartWidget
{
    protected static ?int $sort = 3;
    protected static ?string $heading = '📊 Lượt mượn theo thời gian';

    protected function getData(): array
    {
        $data = LoanTransaction::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $labels = [];
        $values = [];

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = "Tháng $i";
            $values[] = $data[$i] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Số lượt mượn',
                    'data' => $values,
                ],
            ],
            'labels' => $labels,
        ];

    }

    protected function getType(): string
    {
        return 'line';
    }
}
