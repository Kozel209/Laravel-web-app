<?php

namespace App\Filament\Resources\ActivityAreas\Pages;

use App\Filament\Resources\ActivityAreas\ActivityAreaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListActivityAreas extends ListRecords
{
    protected static string $resource = ActivityAreaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
