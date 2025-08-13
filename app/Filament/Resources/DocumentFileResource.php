<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DocumentFileResource\Pages;
use App\Filament\Resources\DocumentFileResource\RelationManagers;
use App\Models\DocumentFile;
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

class DocumentFileResource extends Resource
{
    protected static ?string $model = DocumentFile::class;

    protected static ?string $navigationIcon = 'heroicon-o-paper-clip';
    protected static ?string $navigationGroup = 'Document Management';
    protected static ?string $navigationLabel = 'Document File';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('📄 Document File Upload')
                    ->description('Provide document details and upload the associated file')
                    ->schema([
                        Forms\Components\Grid::make()
                            ->columns([
                                'default' => 1,
                                'md' => 2,
                            ])
                            ->schema([
                                // 🧭 Left Column: Document Info
                                Forms\Components\Group::make()->schema([
                                    Forms\Components\Select::make('document_id')
                                        ->label('Document')
                                        ->relationship('document', 'title')
                                        ->searchable()
                                        ->placeholder('Select a document')
                                        ->helperText('Choose the document to attach this file to.')
                                        ->required(),

                                    Forms\Components\Select::make('uploaded_by')
                                        ->label('Uploaded By')
                                        ->relationship('uploader', 'full_name')
                                        ->searchable()
                                        ->placeholder('Select uploader')
                                        ->helperText('Person who uploaded the file.')
                                        ->required(),

                                    Forms\Components\DateTimePicker::make('uploaded_at')
                                        ->label('Upload Time')
                                        ->default(now())
                                        ->placeholder('Pick upload date and time')
                                        ->helperText('Specify when the file was uploaded.')
                                        ->required(),
                                ]),
                                // 📦 Right Column: File Info
                                Forms\Components\Group::make()->schema([
                                    Forms\Components\FileUpload::make('file_path')
                                        ->label('📎 File')
                                        ->directory('documents/files')
                                        ->preserveFilenames()
                                        ->downloadable()
                                        ->maxSize(10240) // 10MB
                                        ->acceptedFileTypes([
                                            'application/pdf',
                                            'application/msword',
                                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                            'image/jpeg',
                                            'image/png',
                                        ])
                                        ->placeholder('Upload a document file')
                                        ->helperText('Accepted formats: PDF, DOC, DOCX, JPG, PNG.')
                                        ->required()
                                        ->afterStateUpdated(function ($state, callable $set) {
                                            if ($state instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
                                                $set('file_name', $state->getClientOriginalName());
                                                $set('file_type', $state->getClientOriginalExtension());
                                                $set('file_size', round($state->getSize() / 1024, 2));
                                            } elseif (is_string($state)) {
                                                $fullPath = storage_path('app/public/' . $state);
                                                if (file_exists($fullPath)) {
                                                    $set('file_name', basename($fullPath));
                                                    $set('file_type', pathinfo($fullPath, PATHINFO_EXTENSION));
                                                    $set('file_size', round(filesize($fullPath) / 1024, 2));
                                                }
                                            }
                                        }),

                                    Forms\Components\TextInput::make('file_name')
                                        ->label('File Name')
                                        ->readOnly(),

                                    Forms\Components\TextInput::make('file_type')
                                        ->label('File Type')
                                        ->readOnly(),

                                    Forms\Components\TextInput::make('file_size')
                                        ->label('File Size (KB)')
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
                Tables\Columns\TextColumn::make('document.title')
                    ->label('Document')
                    ->searchable(),

                Tables\Columns\TextColumn::make('file_name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('file_type'),

                Tables\Columns\TextColumn::make('file_size')
                    ->label('KB'),

                Tables\Columns\TextColumn::make('uploader.full_name')
                    ->label('Uploader'),

                Tables\Columns\TextColumn::make('uploaded_at')
                    ->dateTime(),
            ])
            ->defaultSort('uploaded_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            NavigationItem::make('Document Files')
                ->icon('heroicon-o-paper-clip')
                ->group('Document Management')
                ->sort(2)
                ->items([
                    NavigationItem::make('Create Document File')
                        ->icon('heroicon-o-plus')
                        ->url(static::getUrl('create'))
                        ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.document-files.create')),
                ])
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.document-files.index')),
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
            'index' => Pages\ListDocumentFiles::route('/'),
            'create' => Pages\CreateDocumentFile::route('/create'),
            'edit' => Pages\EditDocumentFile::route('/{record}/edit'),
        ];
    }
}
