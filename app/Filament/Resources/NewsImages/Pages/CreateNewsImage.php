<?php

namespace App\Filament\Resources\NewsImages\Pages;

use App\Filament\Resources\NewsImages\NewsImageResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\NewsImage;
use Filament\Notifications\Notification;

class CreateNewsImage extends CreateRecord
{
    protected static string $resource = NewsImageResource::class;
    
    public function mount():void{
        abort_if(NewsImage::count() >= 10, 403, 'Досягнуто максимальний ліміт(10)');
    
    parent::mount();
}

}