<?php

namespace App\Filament\Resources\Possibilities;

use App\Filament\Resources\Possibilities\Pages\CreatePossibility;
use App\Filament\Resources\Possibilities\Pages\EditPossibility;
use App\Filament\Resources\Possibilities\Pages\ListPossibilities;
use App\Filament\Resources\Possibilities\Schemas\PossibilityForm;
use App\Filament\Resources\Possibilities\Tables\PossibilitiesTable;
use App\Models\Possibility;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Override;

class PossibilityResource extends Resource
{
    protected static ?string $model = Possibility::class;

    protected static ?string $modelLabel = 'Можливість' ;

    protected static ?string $pluralModelLabel = 'Можливості' ;



    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PossibilityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PossibilitiesTable::configure($table);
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
            'index' => ListPossibilities::route('/'),
            'create' => CreatePossibility::route('/create'),
            'edit' => EditPossibility::route('/{record}/edit'),
        ];
    }
}
