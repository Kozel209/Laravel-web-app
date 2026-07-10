<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\News;
use App\Models\Category;
use App\Models\ActivityArea;
use App\Models\Possibility;
use App\Models\Slide;
use App\Models\NewsImage;


class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Всього Категорій', Category::count() ),
            Stat::make('Всього Новин', News::count() ),
            Stat::make('Всього Напрямів діяльностей', ActivityArea::count() ),
            Stat::make('Всього Можливостей', Possibility::count() ),
            Stat::make('Всього Слайдів', Slide::count() ),
            Stat::make('Всього Зображень Новин', NewsImage::count() ),
        ];
    }
}
