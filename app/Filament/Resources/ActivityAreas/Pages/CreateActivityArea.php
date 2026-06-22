<?php

namespace App\Filament\Resources\ActivityAreas\Pages;

use App\Filament\Resources\ActivityAreas\ActivityAreaResource;
use App\Models\ActivityArea;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateActivityArea extends CreateRecord
{
    protected static string $resource = ActivityAreaResource::class;

    protected function beforeCreate():void{
    if (ActivityArea::count() >= 10){
            Notification::make()
            ->danger()
            ->title('Ліміт вичерпано')
            ->body('Ви не можете додати більше 10 записів. Будь ласка, видаліть старі записи')
            ->send();

            $this->halt();
        }
    }
}

