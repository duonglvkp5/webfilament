<?php

namespace App\Filament\Resources\DocumentNumberResource\Pages;

use App\Filament\Resources\DocumentNumberResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDocumentNumber extends EditRecord
{
    protected static string $resource = DocumentNumberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
