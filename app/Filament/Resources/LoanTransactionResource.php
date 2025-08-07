<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LoanTransactionResource\Pages;
use App\Filament\Resources\LoanTransactionResource\RelationManagers;
use App\Models\LoanTransaction;
use App\Models\User;
use App\Enums\ReturnStatusEnum;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class LoanTransactionResource extends Resource
{
    protected static ?string $model = LoanTransaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';
    protected static ?int $navigationSort = 0;
    protected static ?string $navigationGroup = 'Loan/Circulation Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\Select::make('user_id')
                        ->label('Người mượn')
                        ->relationship('user', 'full_name')
                        ->searchable()
                        ->required(),

                    Forms\Components\DatePicker::make('loan_date')
                        ->label('Ngày mượn')
                        ->required(),

                    Forms\Components\DatePicker::make('return_date')
                        ->label('Ngày trả')
                        ->nullable(),

                    Forms\Components\TextInput::make('purpose')
                        ->label('Mục đích')
                        ->required(),

                    Forms\Components\Select::make('status')
                        ->label('Trạng thái')
                        ->options([
                            'returned' => ReturnStatusEnum::RETURNED->value,
                            'not_returned' => ReturnStatusEnum::NOT_RETURNED->value,
                        ])
                        ->required(),
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([
                Tables\Columns\TextColumn::make('user.full_name'),
                Tables\Columns\TextColumn::make('loan_date')
                    ->date(),
                Tables\Columns\TextColumn::make('return_date')
                    ->date(),
                Tables\Columns\TextColumn::make('purpose'),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'not_returned' => 'warning',
                        'returned' => 'success',
                    ]),
            ])
            ->defaultSort('loan_date', 'desc')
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
            'index' => Pages\ListLoanTransactions::route('/'),
            'create' => Pages\CreateLoanTransaction::route('/create'),
            'edit' => Pages\EditLoanTransaction::route('/{record}/edit'),
        ];
    }
}
