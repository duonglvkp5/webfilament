<?php

namespace App\Filament\Resources\DocumentResource\Pages;

use App\Filament\Resources\DocumentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDocuments extends ListRecords
{
    protected static string $resource = DocumentResource::class;
    protected static ?string $navigationLabel = 'All Documents'; // Cấp 2
    protected static ?string $navigationParentItem = 'Documents'; // Cha là Documents
    protected static ?int $navigationSort = 1;
    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
