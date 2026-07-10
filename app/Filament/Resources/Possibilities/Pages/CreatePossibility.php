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

     public function mount():void{
        abort_if(Possibility::count() >= 10, 403, 'Досягнуто максимальний ліміт(10)');
    
    parent::mount();

}

    
    
}

