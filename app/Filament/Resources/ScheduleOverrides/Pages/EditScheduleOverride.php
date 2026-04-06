<?php

namespace App\Filament\Resources\ScheduleOverrides\Pages;

use App\Filament\Resources\ScheduleOverrides\ScheduleOverrideResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditScheduleOverride extends EditRecord
{
    protected static string $resource = ScheduleOverrideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
