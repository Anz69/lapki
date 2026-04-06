<?php

namespace App\Filament\Resources\SlotOverrides\Pages;

use App\Filament\Resources\SlotOverrides\SlotOverrideResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSlotOverride extends EditRecord
{
    protected static string $resource = SlotOverrideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
