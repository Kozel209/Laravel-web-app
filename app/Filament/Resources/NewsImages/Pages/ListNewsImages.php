<?php

namespace App\Filament\Resources\NewsImages\Pages;

use App\Filament\Resources\NewsImages\NewsImageResource;
use App\Models\NewsImage;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNewsImages extends ListRecords
{
    protected static string $resource = NewsImageResource::class;
    
    protected function getHeaderActions(): array
    {   
        $count = NewsImage::count();

        return [
            CreateAction::make()
            ->disabled(fn (): bool => $count >= 10)
                ->tooltip(fn (): ?string => 
                    $count >= 10
                        ? 'Досягнуто максимальний ліміт слайдів (10)' 
                        : 'Створити новий слайд'
                ),
        ];
    }
}
