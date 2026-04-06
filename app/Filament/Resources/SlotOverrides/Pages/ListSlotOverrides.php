<?php

namespace App\Filament\Resources\SlotOverrides\Pages;

use App\Filament\Resources\SlotOverrides\SlotOverrideResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSlotOverrides extends ListRecords
{
    protected static string $resource = SlotOverrideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
