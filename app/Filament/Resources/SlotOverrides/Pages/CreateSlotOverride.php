<?php

namespace App\Filament\Resources\SlotOverrides\Pages;

use App\Filament\Resources\SlotOverrides\SlotOverrideResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSlotOverride extends CreateRecord
{
    protected static string $resource = SlotOverrideResource::class;
}
