<?php

namespace App\Filament\Resources\ActivityAreas;

use App\Filament\Resources\ActivityAreas\Pages\CreateActivityArea;
use App\Filament\Resources\ActivityAreas\Pages\EditActivityArea;
use App\Filament\Resources\ActivityAreas\Pages\ListActivityAreas;
use App\Filament\Resources\ActivityAreas\Schemas\ActivityAreaForm;
use App\Filament\Resources\ActivityAreas\Tables\ActivityAreasTable;
use App\Models\ActivityArea;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ActivityAreaResource extends Resource
{
    protected static ?string $model = ActivityArea::class;

    protected static ?string $modelLabel = 'Напрям діяльності';

    protected static ?string $pluralModelLabel = 'Напрями діяльностей';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ActivityAreaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ActivityAreasTable::configure($table);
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
            'index' => ListActivityAreas::route('/'),
            'create' => CreateActivityArea::route('/create'),
            'edit' => EditActivityArea::route('/{record}/edit'),
        ];
    }
}
