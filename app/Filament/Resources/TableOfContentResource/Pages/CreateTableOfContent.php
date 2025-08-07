<?php

namespace App\Filament\Resources\TableOfContentResource\Pages;

use App\Filament\Resources\TableOfContentResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTableOfContent extends CreateRecord
{
    protected static string $resource = TableOfContentResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
