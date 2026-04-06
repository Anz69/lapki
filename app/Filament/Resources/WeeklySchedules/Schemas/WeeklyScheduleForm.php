<?php

namespace App\Filament\Resources\WeeklySchedules\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class WeeklyScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('weekday')
                    ->options([
                        1 => 'Пн',
                        2 => 'Вт',
                        3 => 'Ср',
                        4 => 'Чт',
                        5 => 'Пт',
                        6 => 'Сб',
                        7 => 'Вс',
                    ])
                    ->required()
                    ->native(false),
                TimePicker::make('start_time')
                    ->required(),
                TimePicker::make('end_time')
                    ->required(),
                Toggle::make('is_enabled')
                    ->required(),
            ]);
    }
}
