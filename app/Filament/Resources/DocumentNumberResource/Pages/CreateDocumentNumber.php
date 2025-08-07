<?php

namespace App\Filament\Resources\DocumentNumberResource\Pages;

use App\Filament\Resources\DocumentNumberResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDocumentNumber extends CreateRecord
{
    protected static string $resource = DocumentNumberResource::class;
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
