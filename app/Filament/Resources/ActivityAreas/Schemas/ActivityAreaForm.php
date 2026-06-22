<?php

namespace App\Filament\Resources\ActivityAreas\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ActivityAreaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->label('Іконка')
                    ->image()
                    ->required(),
                TextInput::make('title')
                    ->label('Назва')
                    ->required(),
                TextInput::make('Опис')
                    ->required(),
            ]);
    }
}
