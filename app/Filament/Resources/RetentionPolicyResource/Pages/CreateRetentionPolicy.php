<?php

namespace App\Filament\Resources\RetentionPolicyResource\Pages;

use App\Filament\Resources\RetentionPolicyResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateRetentionPolicy extends CreateRecord
{
    protected static string $resource = RetentionPolicyResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
