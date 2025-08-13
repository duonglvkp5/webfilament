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

use Filament\Navigation\NavigationItem;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\CreateRecord;

class LoanTransactionResource extends Resource
{
    protected static ?string $model = LoanTransaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';
    protected static ?string $navigationLabel = 'LoanTransaction';
    protected static ?int $navigationSort = 0;
    protected static ?string $navigationGroup = 'Loan/Circulation Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Loan Information')
                    ->description('Details about the borrowing transaction')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\Select::make('user_id')
                                ->label('Borrower')
                                ->relationship('user', 'full_name')
                                ->searchable()
                                ->placeholder('Select a user')
                                ->required(),

                            Forms\Components\DatePicker::make('loan_date')
                                ->label('Loan Date')
                                ->required(),

                            Forms\Components\TextInput::make('purpose')
                                ->label('Purpose')
                                ->placeholder('Enter purpose of loan')
                                ->required(),

                            Forms\Components\DatePicker::make('return_date')
                                ->label('Return Date')
                                ->placeholder('Select return date')
                                ->nullable(),

                            Forms\Components\Select::make('status')
                                ->label('Status')
                                ->options([
                                    'returned' => ReturnStatusEnum::RETURNED->value,
                                    'not_returned' => ReturnStatusEnum::NOT_RETURNED->value,
                                ])
                                ->required(),
                        ]),
                    ]),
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
                    ->color(fn ($state) => match ($state) {
                        'not_returned' => 'warning',
                        'returned' => 'success', 
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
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

    public static function getNavigationItems(): array
    {
        return [
            NavigationItem::make('Loan Transaction')
                ->icon('heroicon-o-arrow-path')
                ->group('Loan/Circulation Management')
                ->sort(0)
                ->items([
                    NavigationItem::make('Create LoanTransaction')
                        ->icon('heroicon-o-plus')
                        ->url(static::getUrl('create'))
                        ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.loan-transactions.create')),
                ])
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.loan-transactions.index')),
        ];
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
