<?php

namespace App\Filament\Resources\News\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Toggle;

class NewsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title_uk')
                    ->label('Назва')
                    ->maxLength(60)
                    ->required()
                    ->unique(ignoreRecord:true)
                    ->validationMessages([
                    'unique' => 'Дана назва уже існує',
                    ]),
                   

                TextInput::make('title_en')
                    ->label('Назва (англ.)')
                    ->maxLength(60)
                    ->required()
                    ->unique(ignoreRecord:true)
                    ->validationMessages([
                    'unique' => 'Дана назва уже існує',
                    ]),

                Textarea::make('content_uk')
                    ->label('Текст')
                    ->required()
                    ->columnSpanFull(),

                Textarea::make('content_en')
                    ->label('Текст (англ.)')
                    ->required()
                    ->columnSpanFull(),

                Textarea::make('description_uk')
                    ->label('Короткий опис')
                    ->required()
                    ->maxLength(180)
                    ->columnSpanFull(),

                Textarea::make('description_en')
                    ->label('Короткий опис (англ.)')
                    ->required()
                    ->maxLength(180)
                    ->columnSpanFull(),

                 DatePicker::make('publishead_at')
                ->label('Дата публікації'),

                FileUpload::make('image')
                    ->label('Іконка')
                    ->image()
                    ->maxSize(1000)
                    ->required(),

                
                Toggle::make('main_news')
                    ->label('Головна новина')
                    ->default(false),
                

                Select::make('category_id')
                    ->label('Категорія')
                    ->required()
                    ->preload()
                    ->relationship('category', 'title_uk'),


                Select::make('category_id')
                    ->label('Категорія(англ.)')
                    ->required()
                    ->preload()
                    ->relationship('category', 'title_en')
                    
            ]);
    }
}
