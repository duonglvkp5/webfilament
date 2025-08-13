<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DocumentResource\Pages;
use App\Filament\Resources\DocumentResource\RelationManagers;
use App\Models\Document;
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


class DocumentResource extends Resource
{
    protected static ?string $model = Document::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Documents';

    protected static ?int $navigationSort = 0;
    protected static ?string $navigationGroup = 'Document Management';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                    Forms\Components\Section::make('📄 Document Information')
                        ->description('Provide basic details about the document')
                        ->schema([
                            Forms\Components\Grid::make(2)->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Title')
                                    ->placeholder('Enter the document title...')
                                    ->helperText('This will be the main heading of your document.')
                                    ->required(),

                                Forms\Components\Select::make('category_id')
                                    ->label('Category')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->placeholder('Select a category')
                                    ->required(),
                            ]),
                        ]),
                    Forms\Components\Section::make('📎 Main Attachment')
                        ->description('Upload the primary file for this document')
                        ->schema([
                            Forms\Components\FileUpload::make('main_file_path')
                                ->label('Main File')
                                ->disk('public')
                                ->directory('documents')
                                ->visibility('public')
                                ->downloadable()
                                ->openable()
                                ->acceptedFileTypes([
                                    'application/pdf',
                                    'application/msword',
                                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                    'image/jpeg',
                                    'image/png'
                                ])
                                ->required()
                                ->afterStateUpdated(function ($state, callable $set) {
                                    if ($state instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
                                        // Lấy loại file từ extension
                                        $set('main_file_type', $state->getClientOriginalExtension());

                                    } elseif (is_string($state)) {
                                        // Trường hợp file đã tồn tại
                                        $fullPath = storage_path('app/public/' . $state);
                                        if (file_exists($fullPath)) {
                                            $set('main_file_type', pathinfo($fullPath, PATHINFO_EXTENSION));
                                        }
                                    }
                                }),

                            Forms\Components\TextInput::make('main_file_type')
                                ->label('File Type')
                                ->readOnly()
                                ->maxLength(50),
                        ]),
                    Forms\Components\Section::make('📑 Metadata & Policies')
                        ->description('Optional metadata and retention settings')
                        ->schema([
                            Forms\Components\Grid::make(2)->schema([
                                Forms\Components\Select::make('retention_policy_id')
                                    ->label('Retention Policy')
                                    ->relationship('retentionPolicy', 'policy_type')
                                    ->searchable()
                                    ->placeholder('Choose a retention policy')
                                    ->helperText('Optional: Define how long this document should be kept.')
                                    ->nullable(),

                                Forms\Components\Select::make('document_number_id')
                                    ->label('Document Number')
                                    ->relationship('documentNumber', 'number_code')
                                    ->searchable()
                                    ->placeholder('Select a document number')
                                    ->nullable(),
                            ]),
                        ]),

                    Forms\Components\Section::make('📝 Description')
                        ->description('Add detailed content or notes')
                        ->schema([
                            Forms\Components\MarkdownEditor::make('description')
                                ->label('Description')
                                ->placeholder('Write a detailed description...')
                                ->helperText('You can use Markdown to format your content.')
                                ->columnSpan('full')
                                ->nullable(),
                        ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Title')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('CategoryName')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('retentionPolicy.policy_type')
                    ->label('RetentionPolicyType')
                    ->color(fn ($state) => match ($state) {
                        'short_term' => 'warning',
                        'long_term' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('documentNumber.number_code')
                    ->label('NumberCode')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('main_file_type')
                    ->label('FileType'),

                Tables\Columns\TextColumn::make('main_file_path')
                    ->label('File')
                    ->url(fn($record) => $record->main_file_path ? Storage::url($record->main_file_path) : null, true)
                    ->openUrlInNewTab(),

                Tables\Columns\TextColumn::make('created_at')
                    ->date()
                    ->label('Create_At'),
            ])
            ->paginated()
            ->defaultSort('created_at', 'desc')     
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
            NavigationItem::make('Documents')
                ->icon('heroicon-o-document-text')
                ->group('Document Management')
                ->sort(0)
                ->items([
                    NavigationItem::make('Create Documents')
                        ->icon('heroicon-o-plus')
                        ->url(static::getUrl('create'))
                        ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.documents.create')),
                ])
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.dashboard.resources.documents.index')),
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
            'index' => Pages\ListDocuments::route('/'),
            'create' => Pages\CreateDocument::route('/create'),
            'edit' => Pages\EditDocument::route('/{record}/edit'),
        ];
    }
}
