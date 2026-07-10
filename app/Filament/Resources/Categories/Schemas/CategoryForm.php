<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title_uk')
                    ->label('Назва')
                    ->maxLength(60)
                    ->required(),

                TextInput::make('title_en')
                    ->label('Назва(англ.)')
                    ->maxLength(60)
                    ->required(),

               
            ]);
    }
}
