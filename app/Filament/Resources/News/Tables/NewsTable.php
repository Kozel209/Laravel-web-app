<?php

namespace App\Filament\Resources\News\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

use Filament\Tables\Columns\ToggleColumn;



class NewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Назва')
                    ->searchable(),

            
                ImageColumn::make('image')
                ->label('Іконка'),


                TextColumn::make('publishead_at')
                ->label('Дата публікації')
                ->date('d F Y')
                ->sortable(),


                ToggleColumn::make('main_news')
                ->label('Головна новина'),


                TextColumn::make('created_at')
                    ->label('Створено')
                    ->date('d F Y')
                    ->sortable(),
                   
                TextColumn::make('category.title_uk')
                    ->label('Категорія')
                    ->numeric()
                    ->sortable(),


                 

            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }


    


}
