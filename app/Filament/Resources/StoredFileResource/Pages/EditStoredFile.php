<?php

namespace App\Filament\Resources\StoredFileResource\Pages;

use App\Filament\Resources\StoredFileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStoredFile extends EditRecord
{
    protected static string $resource = StoredFileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
