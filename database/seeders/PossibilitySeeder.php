<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Possibility;

class PossibilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $possibilities = [
        [
        
        'description_uk' => 'підтримка інноваційних проєктів та стартапів;
',
        'description_en' => 'Support for innovative projects and startups',
        'image' => '/activity-images/digital-and-green.png',
        ],

        
        [
       
        'description_uk' => 'грантові програми та фінансування досліджень;
',
        'description_en' => 'Grant programs and research funding',
        'image' => '/activity-images/bioecology.png',
        ],


        [
        'description_en' => 'intellectual property consultations;',
        'description_uk' => 'консультації з питань інтелектуальної власності;',
        'image' => '/activity-images/people-activity.png',
        ],


        [
        'description_en' => 'Access to coworking space and innovation infrastructure;',
        'description_uk' => 'Доступ до коворкінгу та інноваційної інфраструктури;
',
        'image' => '/activity-images/rocket.png',
        ],
    ];
    
      foreach($possibilities as $possibility){
        Possibility::create($possibility);
    }


}
}
