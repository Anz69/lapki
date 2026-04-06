<?php

namespace App\Filament\Resources\ScheduleOverrides;

use App\Filament\Resources\ScheduleOverrides\Pages\CreateScheduleOverride;
use App\Filament\Resources\ScheduleOverrides\Pages\EditScheduleOverride;
use App\Filament\Resources\ScheduleOverrides\Pages\ListScheduleOverrides;
use App\Filament\Resources\ScheduleOverrides\Pages\ViewScheduleOverride;
use App\Filament\Resources\ScheduleOverrides\Schemas\ScheduleOverrideForm;
use App\Filament\Resources\ScheduleOverrides\Schemas\ScheduleOverrideInfolist;
use App\Filament\Resources\ScheduleOverrides\Tables\ScheduleOverridesTable;
use App\Models\ScheduleOverride;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ScheduleOverrideResource extends Resource
{
    protected static ?string $model = ScheduleOverride::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ScheduleOverrideForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ScheduleOverrideInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ScheduleOverridesTable::configure($table);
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
            'index' => ListScheduleOverrides::route('/'),
            'create' => CreateScheduleOverride::route('/create'),
            'view' => ViewScheduleOverride::route('/{record}'),
            'edit' => EditScheduleOverride::route('/{record}/edit'),
        ];
    }
}
