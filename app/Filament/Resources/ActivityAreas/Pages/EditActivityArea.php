<?php

namespace App\Filament\Resources\ActivityAreas\Pages;

use App\Filament\Resources\ActivityAreas\ActivityAreaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditActivityArea extends EditRecord
{
    protected static string $resource = ActivityAreaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
