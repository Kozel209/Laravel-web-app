<?php

namespace App\Filament\Resources\News\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;

class NewsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Назва')
                    ->required(),
                Textarea::make('content')
                    ->label('Текст')
                    ->required()
                    ->columnSpanFull(),

                FileUpload::make('image')
                    ->label('Іконка')
                    ->image()
                    ->required(),
                Select::make('category_id')
                    ->label('Категорія')
                    ->required()
                    ->preload()
                    ->relationship('category', 'title')
                    
            ]);
    }
}
