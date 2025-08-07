<?php

namespace App\Filament\Resources\StorageBoxResource\Pages;

use App\Filament\Resources\StorageBoxResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStorageBoxes extends ListRecords
{
    protected static string $resource = StorageBoxResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
