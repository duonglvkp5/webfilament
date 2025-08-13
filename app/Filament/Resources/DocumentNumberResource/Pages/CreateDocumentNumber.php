<?php

namespace App\Filament\Resources\DocumentNumberResource\Pages;

use App\Filament\Resources\DocumentNumberResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDocumentNumber extends CreateRecord
{
    protected static string $resource = DocumentNumberResource::class;
    protected static ?string $navigationLabel = 'Create DocumentNumber'; // Cấp 2
    protected static ?string $navigationParentItem = 'DocumentNumber'; 
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
