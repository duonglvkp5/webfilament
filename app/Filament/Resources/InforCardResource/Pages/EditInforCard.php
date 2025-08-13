<?php

namespace App\Filament\Resources\InforCardResource\Pages;

use App\Filament\Resources\InforCardResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInforCard extends EditRecord
{
    protected static string $resource = InforCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
