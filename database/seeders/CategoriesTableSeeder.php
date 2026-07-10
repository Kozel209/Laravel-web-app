<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Facades\DB;


class CategoriesTableSeeder extends Seeder
{
    public function run(): void
    {
       $categories = [
    [
        'title_uk' => 'Новини Наукового парку',
        'title_en' => 'Science Park News',
    ],
    [
        'title_uk' => 'Наукові дослідження',
        'title_en' => 'Scientific Research',
    ],
    [
        'title_uk' => 'Інновації та стартапи',
        'title_en' => 'Innovation and Startups',
    ],
    [
        'title_uk' => 'Гранти та проєкти',
        'title_en' => 'Grants and Projects',
    ],
    [
        'title_uk' => 'Освітні заходи',
        'title_en' => 'Educational Events',
    ],
    [
        'title_uk' => 'Тренінги та семінари',
        'title_en' => 'Training and Seminars',
    ],
    [
        'title_uk' => 'Співпраця з бізнесом',
        'title_en' => 'Business Cooperation',
    ],
    [
        'title_uk' => 'Міжнародна діяльність',
        'title_en' => 'International Activities',
    ],
    [
        'title_uk' => 'Цифрова трансформація',
        'title_en' => 'Digital Transformation',
    ],
];

foreach ($categories as $category) {
    Category::create($category);
}
         
    }

}