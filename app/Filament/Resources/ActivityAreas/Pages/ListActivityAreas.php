<?php

namespace App\Filament\Resources\ActivityAreas\Pages;

use App\Filament\Resources\ActivityAreas\ActivityAreaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use App\Models\ActivityArea;

class ListActivityAreas extends ListRecords
{
    protected static string $resource = ActivityAreaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
            ->disabled(fn (): bool => ActivityArea::count() >= 10)
                ->tooltip(fn (): ?string => 
                    ActivityArea::count() >= 10
                        ? 'Досягнуто максимальний ліміт слайдів (10)' 
                        : 'Створити новий слайд'
                ),
        ];
    }
}
