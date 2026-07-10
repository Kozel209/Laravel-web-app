<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;


class UsersForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->maxLength(255)
                    ->label("Ім'я")
                    ->required(),

                TextInput::make('email')
                    ->maxLength(255)
                    ->label('Емейл')
                    ->required()
                    ->unique(ignoreRecord:true)
                    ->validationMessages([
                    'unique' => 'Даний email уже існує',
                    ]),

                TextInput::make('password')
                    ->maxLength(255)
                    ->label('Пароль')
                    ->required(),

                 Toggle::make('is_admin')
                    ->required()
                    ->label('Адмін'),
                    

            ]);
    }
}
