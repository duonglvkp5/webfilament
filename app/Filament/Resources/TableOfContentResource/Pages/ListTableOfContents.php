<?php

namespace App\Filament\Resources\TableOfContentResource\Pages;

use App\Filament\Resources\TableOfContentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTableOfContents extends ListRecords
{
    protected static string $resource = TableOfContentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
