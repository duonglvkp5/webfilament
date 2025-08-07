<?php

namespace App\Filament\Resources\NumberingRuleResource\Pages;

use App\Filament\Resources\NumberingRuleResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateNumberingRule extends CreateRecord
{
    protected static string $resource = NumberingRuleResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
