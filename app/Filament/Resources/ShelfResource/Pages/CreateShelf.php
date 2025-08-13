<?php

namespace App\Filament\Resources\ShelfResource\Pages;

use App\Filament\Resources\ShelfResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateShelf extends CreateRecord
{
    // protected static ?string $navigationIcon = 'heroicon-o-plus-circle';
    // protected static ?int $navigationSort = 2;
    // protected static ?string $navigationLabel = '➕ Tạo nhiều kệ';
    // protected static ?string $navigationGroup = 'Storage Management';

    protected static string $resource = ShelfResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
