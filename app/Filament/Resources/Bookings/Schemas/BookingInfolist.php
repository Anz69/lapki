<?php

namespace App\Filament\Resources\Bookings\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BookingInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label('User'),
                TextEntry::make('start_at')
                    ->dateTime(),
                TextEntry::make('duration_minutes')
                    ->numeric(),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('nail_shape'),
                TextEntry::make('design_type'),
                TextEntry::make('design_description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('contact_name'),
                TextEntry::make('contact_phone'),
                TextEntry::make('contact_telegram')
                    ->placeholder('-'),
                TextEntry::make('comment')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('design_photos')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('admin_note')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
