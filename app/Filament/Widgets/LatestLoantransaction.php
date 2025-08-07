<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use App\Models\LoanTransaction;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestLoantransaction extends BaseWidget
{
    protected static ?string $heading = '🕘 Giao dịch mượn gần nhất';
    protected static ?int $sort = 4;
    public function table(Table $table): Table
    {
        return $table
            ->query(
                LoanTransaction::query()->latest()->limit(5)
            )
            ->columns([
                // Tables\Columns\TextColumn::make('user.full_name')->searchable()->sortable(),
                // Tables\Columns\TextColumn::make('loan_date')
                //     ->date(),
                // Tables\Columns\TextColumn::make('return_date')
                //     ->date(),
                // Tables\Columns\TextColumn::make('purpose'),
                // Tables\Columns\BadgeColumn::make('status')
                //     ->colors([
                //         'not_returned' => 'warning',
                //         'returned' => 'success',
                //     ]),
                
                Tables\Columns\TextColumn::make('user.full_name')->label('Người mượn'),
                Tables\Columns\TextColumn::make('loan_date')->label('Ngày mượn')->date(),
            ])->paginated(false);
    }
}
