<?php

namespace App\Filament\Resources\PortfolioItems\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PortfolioItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                Textarea::make('caption')
                    ->columnSpanFull(),
                TagsInput::make('tags'),
                FileUpload::make('images')
                    ->disk('public')
                    ->directory('portfolio')
                    ->image()
                    ->multiple()
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_published')
                    ->required(),
                DateTimePicker::make('published_at'),
                TextInput::make('telegram_message_id')
                    ->disabled(),
                TextInput::make('telegram_channel_post_url')
                    ->disabled()
                    ->url(),
            ]);
    }
}
