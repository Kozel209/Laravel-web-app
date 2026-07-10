<?php

namespace App\Filament\Resources\ActivityAreas\Pages;

use App\Filament\Resources\ActivityAreas\ActivityAreaResource;
use App\Models\ActivityArea;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateActivityArea extends CreateRecord
{
    protected static string $resource = ActivityAreaResource::class;

    public function mount():void{
        abort_if(ActivityArea::count() >= 10, 403, 'Досягнуто максимальний ліміт(10)');
    
    parent::mount();

}

}