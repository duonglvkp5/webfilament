<?php

namespace App\Filament\Resources\StorageBoxResource\Pages;

use App\Filament\Resources\StorageBoxResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStorageBox extends EditRecord
{
    protected static string $resource = StorageBoxResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
