<?php

namespace App\Filament\Resources\Possibilities\Pages;

use App\Filament\Resources\Possibilities\PossibilityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPossibility extends EditRecord
{
    protected static string $resource = PossibilityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
