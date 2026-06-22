<?php

namespace App\Filament\Resources\Possibilities\Pages;

use App\Filament\Resources\Possibilities\PossibilityResource;
use App\Models\Possibility;
use Filament\Notifications;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;


class CreatePossibility extends CreateRecord
{
    protected static string $resource = PossibilityResource::class;

    protected function beforeCreate():void{
        
        if (Possibility::count() >= 10){
            Notification::make()
            ->danger()
            ->title('Ліміт вичерпано')
            ->body('Ви не можете додати більше 10 записів. Будь ласка, видаліть старі записи')
            ->send();

            $this->halt();
        }
    }
    
}

