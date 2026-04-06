<?php

namespace App\Filament\Resources\ScheduleOverrides\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ScheduleOverrideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date')
                    ->required(),
                Toggle::make('is_closed')
                    ->required(),
                TimePicker::make('start_time'),
                TimePicker::make('end_time'),
            ]);
    }
}
