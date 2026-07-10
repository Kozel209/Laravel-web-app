<?php

namespace Database\Seeders;

use App\Models\Slide;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class SlideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $slides = [
        [
        'title_uk' => 'Лабораторія з комп’ютерами',
        'title_en' => 'Computer laboratory',
        'image' => 'slides/computer.jpg',
        ],

        [
        'title_uk' => 'Високотехнологічна техніка',
        'title_en' => 'High-tech equipment',
        'image' => 'slides/higth-level.jpg',
        ],


        [
        'title_uk' => 'Цифрове обладнання',
        'title_en' => 'Digital equipment',
        'image' => 'slides/digital.jpg',
        ],


        [
        'title_uk' => 'Екологічні технології',
        'title_en' => 'Environmental technologies',
        'image' => 'slides/ecology.jpg',
        ],

        [
        'title_uk' => 'Робототехніка',
        'title_en' => 'robotics',
        'image' => 'slides/robot.jpg',
        ],


    ];
        
    

    foreach ($slides as $slide) {
    Slide::create($slide);

    }
         
}

        
}


