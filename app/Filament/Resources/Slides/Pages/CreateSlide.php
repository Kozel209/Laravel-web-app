<?php

namespace App\Filament\Resources\Slides\Pages;

use App\Filament\Resources\Slides\SlideResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Slide;

class CreateSlide extends CreateRecord
{
    protected static string $resource = SlideResource::class;

     public function mount():void{
        abort_if(Slide::count() >= 10, 403, 'Досягнуто максимальний ліміт(10)');
    
    parent::mount();

}
}
