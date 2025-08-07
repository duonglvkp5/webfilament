<?php

namespace App\Filament\Resources\InforCardResource\Pages;

use App\Filament\Resources\InforCardResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInforCards extends ListRecords
{
    protected static string $resource = InforCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
