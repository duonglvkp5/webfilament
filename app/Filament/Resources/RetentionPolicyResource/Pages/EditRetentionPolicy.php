<?php

namespace App\Filament\Resources\RetentionPolicyResource\Pages;

use App\Filament\Resources\RetentionPolicyResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRetentionPolicy extends EditRecord
{
    protected static string $resource = RetentionPolicyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
