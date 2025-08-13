<?php

namespace App\Filament\Resources\DocumentFileResource\Pages;

use App\Filament\Resources\DocumentFileResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDocumentFile extends CreateRecord
{
    protected static string $resource = DocumentFileResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
