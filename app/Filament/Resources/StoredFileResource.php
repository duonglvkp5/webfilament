<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StoredFileResource\Pages;
use App\Filament\Resources\StoredFileResource\RelationManagers;
use App\Models\StoredFile;
use App\Models\Document;
use App\Models\StorageBox;
use App\Enums\DocumentStatusEnum;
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
use Illuminate\Support\Facades\Storage;

class StoredFileResource extends Resource
{
    protected static ?string $model = StoredFile::class;

    protected static ?string $navigationIcon = 'heroicon-o-paper-clip';
    protected static ?string $navigationLabel = 'StoredFile';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationGroup = 'Document Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Forms\Components\Section::make('📁 Archive Document')
                //     ->description('Select a document, assign it to a box, and set its current status')
                //     ->schema([
                //         Forms\Components\Grid::make(2)->schema([
                //             Forms\Components\Select::make('document_id')
                //                 ->label('Document')
                //                 ->relationship('document', 'title')
                //                 ->searchable()
                //                 ->placeholder('Select a document to archive')
                //                 ->helperText('Choose from existing documents.')
                //                 ->required(),

                //             Forms\Components\Select::make('box_id')
                //                 ->label('Archive Box')
                //                 ->relationship('box', 'box_code')
                //                 ->searchable()
                //                 ->placeholder('Select an archive box')
                //                 ->helperText('Each box has a unique code for tracking.')
                //                 ->required(),

                //             Forms\Components\Select::make('status')
                //                 ->label('Document Status')
                //                 ->options([
                //                     'available' => DocumentStatusEnum::AVAILABLE->value,
                //                     'borrowed' => DocumentStatusEnum::BORROWED->value,
                //                     'lost' => DocumentStatusEnum::LOST->value,
                //                 ])
                //                 ->placeholder('Select current status')
                //                 ->helperText('Keep track of the document’s condition.')
                //                 ->required(),
                            

                //             Forms\Components\Group::make()->schema([
                //                     Forms\Components\FileUpload::make('file_path')
                //                         ->label('File Attachment')
                //                         ->disk('public')
                //                         ->directory('borrowed_items')
                //                         ->visibility('public')
                //                         ->downloadable()
                //                         ->openable()
                //                         ->maxSize(10240)
                //                         ->acceptedFileTypes([
                //                             'application/pdf',
                //                             'application/msword',
                //                             'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                //                             'image/jpeg',
                //                             'image/png',
                //                         ])
                //                         ->required()
                //                         ->afterStateUpdated(function ($state, callable $set) {
                //                             if ($state instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
                //                                 $set('file_type', $state->getClientOriginalExtension());
                //                                 $set('file_size', round($state->getSize() / 1024, 2));
                //                             } elseif (is_string($state)) {
                //                                 $fullPath = storage_path('app/public/' . $state);
                //                                 if (file_exists($fullPath)) {
                //                                     $set('file_type', pathinfo($fullPath, PATHINFO_EXTENSION));
                //                                     $set('file_size', round(filesize($fullPath) / 1024, 2));
                //                                 }
                //                             }
                //                         }),

                //                     Forms\Components\TextInput::make('file_type')
                //                         ->label('File Type')
                //                         ->readOnly(),

                //                     Forms\Components\TextInput::make('file_size')
                //                         ->label('File Size (KB)')
                //                         ->readOnly(),
                //                 ]),
                //                 ]),
                //     ]),

                Forms\Components\Section::make('📁 Archive Document')
                    ->description('Select a document, assign it to a box, and set its current status')
                    ->schema([
                        Forms\Components\Grid::make()
                            ->columns([
                                'default' => 1,
                                'md' => 2,
                            ])
                            ->schema([
                                // 🔹 Left Column: Document Info
                                Forms\Components\Group::make()->schema([
                                    Forms\Components\Select::make('document_id')
                                        ->label('📄 Document')
                                        ->relationship('document', 'title')
                                        ->searchable()
                                        ->placeholder('Select a document to archive')
                                        ->helperText('Choose from existing documents.')
                                        ->required(),

                                    Forms\Components\Select::make('status')
                                        ->label('📌 Document Status')
                                        ->options([
                                            'available' => DocumentStatusEnum::AVAILABLE->value,
                                            'borrowed' => DocumentStatusEnum::BORROWED->value,
                                            'lost' => DocumentStatusEnum::LOST->value,
                                        ])
                                        ->placeholder('Select current status')
                                        ->helperText('Keep track of the document’s condition.')
                                        ->required(),

                                    Forms\Components\Select::make('box_id')
                                        ->label('📦 Archive Box')
                                        ->relationship('box', 'box_code')
                                        ->searchable()
                                        ->placeholder('Select an archive box')
                                        ->helperText('Each box has a unique code for tracking.')
                                        ->required(),
                                ]),

                                // 🔸 Right Column: File Info
                                Forms\Components\Group::make()->schema([
                                    Forms\Components\FileUpload::make('file_path')
                                        ->label('📎 File Attachment')
                                        ->disk('public')
                                        ->directory('stored_files')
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
                                        ->label('📁 File Type')
                                        ->readOnly(),

                                    Forms\Components\TextInput::make('file_size')
                                        ->label('📏 File Size (KB)')
                                        ->readOnly(),
                                ]),
                            ]),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('document.title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('box.box_code')->searchable()->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->color(fn ($state) => match ($state) {
                        'available' => 'success',
                        'borrowed' => 'warning',
                        'lost' => 'danger',  
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('file_type')
                    ->label('Loại file'),

                Tables\Columns\TextColumn::make('file_size')
                    ->label('Kích thước (bytes)')
                    ->formatStateUsing(fn($state) => $state ? number_format($state) . ' bytes' : null),

                Tables\Columns\TextColumn::make('file_path')
                    ->label('Tệp')
                    ->url(fn($record) => $record->file_path ? Storage::url($record->file_path) : null, true)
                    ->openUrlInNewTab(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Ngày tạo')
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
            NavigationItem::make('StoredFile')
                ->icon('heroicon-o-paper-clip')
                ->group('Document Management')
                ->sort(3)
                ->items([
                    NavigationItem::make('Create StoredFile')
                        ->icon('heroicon-o-plus')
                        ->url(static::getUrl('create'))
                        ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.stored-files.create')),
                ])
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.stored-files.index')),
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
            'index' => Pages\ListStoredFiles::route('/'),
            'create' => Pages\CreateStoredFile::route('/create'),
            'edit' => Pages\EditStoredFile::route('/{record}/edit'),
        ];
    }
}
