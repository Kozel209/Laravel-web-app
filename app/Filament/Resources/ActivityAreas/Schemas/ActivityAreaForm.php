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
                    ->maxSize(1000)
                    ->directory('activity-images')
                    ->required(),

                TextInput::make('title_uk')
                    ->label('Назва')
                    ->maxLength(120)
                    ->required(),

                TextInput::make('title_en')
                    ->label('Назва (англ.)')
                    ->maxLength(120)
                    ->required(),
                TextInput::make('description_uk')
                    ->label('Опис')
                    ->maxLength(180)
                    ->required(),
                TextInput::make('description_en')
                    ->label('Опис (англ.)')
                    ->maxLength(180)
                    ->required(),
            ]);
    }
}
