<?php

namespace App\Filament\Resources\NewsImages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;


class NewsImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->image()
                    ->label('Іконка')
                    ->required()
                    ->multiple()
                    ->maxSize(1000)
                    ->disk('public')
                    ->directory('news-images'),
                    
                Select::make('news_id')
                    ->label('Новина')
                    ->required()
                    ->relationship('news', 'title_uk'),
            ]);
    }
}
