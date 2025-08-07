<?php

namespace App\Filament\Resources\InforCardResource\Pages;

use App\Filament\Resources\InforCardResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateInforCard extends CreateRecord
{
    protected static string $resource = InforCardResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
