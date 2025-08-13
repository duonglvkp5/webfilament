<?php

namespace App\Filament\Resources\WorkAreaResource\Pages;

use App\Filament\Resources\WorkAreaResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateWorkArea extends CreateRecord
{
    protected static string $resource = WorkAreaResource::class;
    protected static ?string $navigationLabel = 'Create WorkArea'; // Cấp 2
    protected static ?string $navigationParentItem = 'WorkArea';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
