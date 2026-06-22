<?php

namespace App\Filament\Resources\Possibilities\Pages;

use App\Filament\Resources\Possibilities\PossibilityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPossibilities extends ListRecords
{
    protected static string $resource = PossibilityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
