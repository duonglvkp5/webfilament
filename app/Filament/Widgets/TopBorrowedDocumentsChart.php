<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\BorrowedItem;
use Illuminate\Support\Facades\DB;

class TopBorrowedDocumentsChart extends ChartWidget
{
    protected static ?string $heading = '🔝 Top văn bản mượn nhiều nhất';
    protected static ?int $sort = 3;
    protected function getData(): array
    {
        $topDocuments = BorrowedItem::select('document_id', DB::raw('COUNT(*) as borrow_count'))
            ->groupBy('document_id')
            ->orderByDesc('borrow_count')
            ->take(5)
            ->with('document') // assuming BorrowedItem belongsTo Document
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Lượt mượn',
                    'data' => $topDocuments->pluck('borrow_count')->toArray(),
                ],
            ],
            'labels' => $topDocuments->pluck('document.title')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
