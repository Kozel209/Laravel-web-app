<?php

namespace App\Filament\Resources\Slides\Pages;

use App\Filament\Resources\Slides\SlideResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use App\Models\Slide;

class ListSlides extends ListRecords
{
    protected static string $resource = SlideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
            ->disabled(fn (): bool => Slide::count() >= 10)
                ->tooltip(fn (): ?string => 
                    Slide::count() >= 10
                        ? 'Досягнуто максимальний ліміт слайдів (10)' 
                        : 'Створити новий слайд'
                ),
        ];
    }
}
