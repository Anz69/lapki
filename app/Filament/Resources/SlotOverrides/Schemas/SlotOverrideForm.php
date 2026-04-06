<?php

namespace App\Filament\Resources\SlotOverrides\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SlotOverrideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date')
                    ->required(),
                TimePicker::make('time')
                    ->required(),
                Toggle::make('is_enabled')
                    ->required(),
                TextInput::make('reason'),
            ]);
    }
}
