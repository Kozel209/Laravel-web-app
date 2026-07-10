<?php

namespace App\Filament\Resources\Possibilities\Pages;

use App\Filament\Resources\Possibilities\PossibilityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use App\Models\Possibility;


class ListPossibilities extends ListRecords
{
    protected static string $resource = PossibilityResource::class;    

    protected function getHeaderActions(): array
    {
        return [

            CreateAction::make()
                ->disabled(fn (): bool => Possibility::count() >= 10)
                ->tooltip(fn (): ?string => 
                    Possibility::count() >= 10
                        ? 'Досягнуто максимальний ліміт слайдів (10)' 
                        : 'Створити новий слайд'
                ),

            
        ];
    }
}
