<?php

namespace App\Filament\Resources\StorageBoxResource\Pages;

use App\Filament\Resources\StorageBoxResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateStorageBox extends CreateRecord
{
    protected static string $resource = StorageBoxResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
