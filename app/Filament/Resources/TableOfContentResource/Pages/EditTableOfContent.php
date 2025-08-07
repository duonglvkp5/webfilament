<?php

namespace App\Filament\Resources\TableOfContentResource\Pages;

use App\Filament\Resources\TableOfContentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTableOfContent extends EditRecord
{
    protected static string $resource = TableOfContentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
