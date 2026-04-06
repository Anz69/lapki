<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('key')
                    ->options([
                        'slot_step_minutes' => 'Шаг слотов (мин)',
                        'booking_duration_minutes' => 'Длительность записи (мин)',
                        'booking_buffer_minutes' => 'Буфер между записями (мин)',
                        'telegram_admin_ids' => 'Telegram ID админов (JSON array)',
                        'telegram_channel_id' => 'Канал для автопостинга',
                    ])
                    ->required(),
                Textarea::make('value')
                    ->formatStateUsing(fn ($state) => is_array($state) ? json_encode($state, JSON_UNESCAPED_UNICODE) : (string) $state)
                    ->dehydrateStateUsing(function ($state) {
                        $decoded = json_decode((string) $state, true);
                        return json_last_error() === JSON_ERROR_NONE ? $decoded : $state;
                    })
                    ->columnSpanFull(),
            ]);
    }
}
