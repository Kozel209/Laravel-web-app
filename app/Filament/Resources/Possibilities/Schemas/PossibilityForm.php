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
                    ->maxSize(100),
                TextInput::make('title')
                    ->label('Назва')
                    ->required(),
                TextInput::make('description')
                    ->label('Опис')
                    ->required(),
            ]);
    }
}
