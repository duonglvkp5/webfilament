<?php

namespace App\Filament\Resources\DocumentNumberResource\Pages;

use App\Filament\Resources\DocumentNumberResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDocumentNumbers extends ListRecords
{
    protected static string $resource = DocumentNumberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
