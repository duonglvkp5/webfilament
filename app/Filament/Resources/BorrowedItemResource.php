<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BorrowedItemResource\Pages;
use App\Filament\Resources\BorrowedItemResource\RelationManagers;
use App\Models\BorrowedItem;
use App\Models\LoanTransaction;
use App\Models\Document;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use Illuminate\Support\Facades\Storage;

use Filament\Navigation\NavigationItem;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\CreateRecord;

class BorrowedItemResource extends Resource
{
    protected static ?string $model = BorrowedItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationLabel = 'BorrowedItem';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationGroup = 'Loan/Circulation Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Borrowed Document Details')
                    ->description('Specify the loan session and document condition')
                    ->schema([
                        Forms\Components\Grid::make()
                            ->columns([
                                'default' => 1,
                                'md' => 2,
                            ])
                            ->schema([
                                // 🔹 Left Column: Loan & Document Info
                                Forms\Components\Group::make()->schema([
                                    Forms\Components\Select::make('loan_id')
                                        ->label('Loan Session')
                                        ->relationship('loanTransaction', 'id')
                                        ->searchable()
                                        ->placeholder('Select loan session')
                                        ->required(),

                                    Forms\Components\Select::make('document_id')
                                        ->label('Document')
                                        ->relationship('document', 'title')
                                        ->searchable()
                                        ->placeholder('Select document')
                                        ->required(),

                                    Forms\Components\TextInput::make('condition_before')
                                        ->label('Condition Before')
                                        ->placeholder('E.g. Good, Slightly worn...')
                                        ->nullable(),

                                    Forms\Components\TextInput::make('condition_after')
                                        ->label('Condition After')
                                        ->placeholder('E.g. Damaged, Intact...')
                                        ->nullable(),
                                ]),

                                // 🔸 Right Column: File Info
                                Forms\Components\Group::make()->schema([
                                    Forms\Components\FileUpload::make('file_path')
                                        ->label('File Attachment')
                                        ->disk('public')
                                        ->directory('borrowed_items')
                                        ->visibility('public')
                                        ->downloadable()
                                        ->openable()
                                        ->maxSize(10240)
                                        ->acceptedFileTypes([
                                            'application/pdf',
                                            'application/msword',
                                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                            'image/jpeg',
                                            'image/png',
                                        ])
                                        ->required()
                                        ->afterStateUpdated(function ($state, callable $set) {
                                            if ($state instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
                                                $set('file_type', $state->getClientOriginalExtension());
                                                $set('file_size', round($state->getSize() / 1024, 2));
                                            } elseif (is_string($state)) {
                                                $fullPath = storage_path('app/public/' . $state);
                                                if (file_exists($fullPath)) {
                                                    $set('file_type', pathinfo($fullPath, PATHINFO_EXTENSION));
                                                    $set('file_size', round(filesize($fullPath) / 1024, 2));
                                                }
                                            }
                                        }),

                                    Forms\Components\TextInput::make('file_type')
                                        ->label('File Type')
                                        ->readOnly(),

                                    Forms\Components\TextInput::make('file_size')
                                        ->label('File Size (KB)')
                                        ->readOnly(),
                                ]),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([
                Tables\Columns\TextColumn::make('loanTransaction.id')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('document.title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('condition_before')->sortable(),
                Tables\Columns\TextColumn::make('condition_after')->sortable(),
                Tables\Columns\TextColumn::make('file_type'),

                Tables\Columns\TextColumn::make('file_size')
                    ->formatStateUsing(fn($state) => $state ? number_format($state) . ' bytes' : null),

                Tables\Columns\TextColumn::make('file_path')
                    ->url(fn($record) => $record->file_path ? Storage::url($record->file_path) : null, true)
                    ->openUrlInNewTab(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime(),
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
            NavigationItem::make('Borrowed Item')
                ->icon('heroicon-o-book-open')
                ->group('Loan/Circulation Management')
                ->sort(1)
                ->items([
                    NavigationItem::make('Create BorrowedItem')
                        ->icon('heroicon-o-plus')
                        ->url(static::getUrl('create'))
                        ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.borrowed-items.create')),
                ])
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.borrowed-items.index')),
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
            'index' => Pages\ListBorrowedItems::route('/'),
            'create' => Pages\CreateBorrowedItem::route('/create'),
            'edit' => Pages\EditBorrowedItem::route('/{record}/edit'),
        ];
    }
}
