<?php

namespace App\Filament\Resources\SlotOverrides\Pages;

use App\Filament\Resources\SlotOverrides\SlotOverrideResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSlotOverride extends ViewRecord
{
    protected static string $resource = SlotOverrideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
