<?php

namespace App\Filament\Resources\Slides\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile; 

class SlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title_uk')
                    ->label('Назва')
                    ->required()
                    ->maxLength(60)
                    ->unique(ignoreRecord:true)
                    ->validationMessages([
                    'unique' => 'Дана назва уже існує',
                    ]),

                TextInput::make('title_en')
                    ->label('Назва (англ.)')
                    ->required()
                    ->maxLength(60)
                    ->unique(ignoreRecord:true)
                    ->validationMessages([
                    'unique' => 'Дана назва уже існує',
                    ]),

                FileUpload::make('image')
                    ->label('Слайд')
                    ->image()
                    ->maxSize(1000)
                  
                    ->disk('public')
                    ->directory('slides')
                    ->required(),
            ]);
    }
}

