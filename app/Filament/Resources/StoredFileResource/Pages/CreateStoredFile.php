<?php

namespace App\Filament\Resources\StoredFileResource\Pages;

use App\Filament\Resources\StoredFileResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateStoredFile extends CreateRecord
{
    protected static string $resource = StoredFileResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
