<?php

namespace App\Filament\Resources\SlotOverrides;

use App\Filament\Resources\SlotOverrides\Pages\CreateSlotOverride;
use App\Filament\Resources\SlotOverrides\Pages\EditSlotOverride;
use App\Filament\Resources\SlotOverrides\Pages\ListSlotOverrides;
use App\Filament\Resources\SlotOverrides\Pages\ViewSlotOverride;
use App\Filament\Resources\SlotOverrides\Schemas\SlotOverrideForm;
use App\Filament\Resources\SlotOverrides\Schemas\SlotOverrideInfolist;
use App\Filament\Resources\SlotOverrides\Tables\SlotOverridesTable;
use App\Models\SlotOverride;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SlotOverrideResource extends Resource
{
    protected static ?string $model = SlotOverride::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return SlotOverrideForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SlotOverrideInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SlotOverridesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSlotOverrides::route('/'),
            'create' => CreateSlotOverride::route('/create'),
            'view' => ViewSlotOverride::route('/{record}'),
            'edit' => EditSlotOverride::route('/{record}/edit'),
        ];
    }
}
