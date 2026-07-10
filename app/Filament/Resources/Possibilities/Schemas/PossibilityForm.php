<?php

namespace App\Filament\Resources\Possibilities\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class PossibilityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->label('Іконка')
                    ->image()
                    ->required()
                    ->acceptedFileTypes(['image/svg+xml', 'image/png'])
                    ->maxSize(100)
                    ->disk('public')
                    ->validationMessages([
                    'mimetypes' => 'Файл має бути у форматі SVG або PNG.',
                    ])
                    ->directory('possibility'),
                    
                   

                TextInput::make('description_uk')
                    ->maxLength(120)
                    ->label('Опис')
                    ->required(),

                TextInput::make('description_en')
                    ->maxLength(120)
                    ->label('Опис (англ.)')
                    ->required(),
            ]);
    }
}
