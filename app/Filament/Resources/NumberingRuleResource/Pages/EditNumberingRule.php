<?php

namespace App\Filament\Resources\NumberingRuleResource\Pages;

use App\Filament\Resources\NumberingRuleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNumberingRule extends EditRecord
{
    protected static string $resource = NumberingRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
