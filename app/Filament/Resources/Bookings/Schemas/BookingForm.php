<?php

namespace App\Filament\Resources\Bookings\Schemas;

use App\Enums\BookingStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                DateTimePicker::make('start_at')
                    ->required(),
                TextInput::make('duration_minutes')
                    ->required()
                    ->numeric()
                    ->default(120),
                Select::make('status')
                    ->options(BookingStatus::class)
                    ->default('new')
                    ->required(),
                TextInput::make('nail_shape')
                    ->required(),
                TextInput::make('design_type')
                    ->required(),
                Textarea::make('design_description')
                    ->columnSpanFull(),
                TextInput::make('contact_name')
                    ->required(),
                TextInput::make('contact_phone')
                    ->tel()
                    ->required(),
                TextInput::make('contact_telegram')
                    ->prefix('@'),
                Textarea::make('comment')
                    ->columnSpanFull(),
                FileUpload::make('design_photos')
                    ->disk('public')
                    ->directory('booking-designs')
                    ->image()
                    ->multiple()
                    ->columnSpanFull(),
                Textarea::make('admin_note')
                    ->columnSpanFull(),
            ]);
    }
}
