<?php

namespace App\Filament\Resources\ActivityAreas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ActivityAreasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            
            ->columns([
                ImageColumn::make('image')
                ->label('Іконка'),
                TextColumn::make('title')
                    ->label('Назва')
                    ->searchable(),

                TextColumn::make('title_en')
                    ->label('Назва (англ.)')
                    ->searchable(),

                TextColumn::make('description')
                    ->label('Опис')
                    ->searchable(),

                TextColumn::make('description_en')
                    ->label('Опис (англ.)')
                    ->searchable(),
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
