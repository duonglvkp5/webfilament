<?php

namespace App\Filament\Resources\StoredFileResource\Pages;

use App\Filament\Resources\StoredFileResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateStoredFile extends CreateRecord
{
    protected static string $resource = StoredFileResource::class;
    protected static ?string $navigationLabel = 'Create StoredFile'; // Cấp 2
    protected static ?string $navigationParentItem = 'StoredFile';
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
