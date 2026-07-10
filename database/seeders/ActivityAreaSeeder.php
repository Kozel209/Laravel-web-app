<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ActivityArea;

class ActivityAreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $activities = [
        [
        'title_uk' => 'Цифрова та зелена трансформація;',
        'description_uk' => 'Впровадження сучасних цифрових рішень і сталих технологій для розвитку економіки та суспільства.',
        'description_en' => 'Implementation of modern digital solutions and sustainable technologies for economic and social development.',
        'title_en' => 'Digital and green transformation',
        'image' => '/activity-images/digital-and-green.png',
        ],

        
        [
        'title_uk' => 'Екологія, біоекономіка та агротехнології;',
        'description_uk' => 'Розвиток екологічних рішень, біоекономіки та інноваційних технологій в аграрній сфері.',
        'description_en' => 'Advancing environmental solutions, the bioeconomy, and innovative agricultural technologies.',
        'title_en' => 'Ecology, bioeconomy, and agrotechnologies',
        'image' => '/activity-images/bioecology.png',
        ],


        [
        'title_uk' => 'Цифровізація громад та бізнесу;',
        'title_en' => 'Digitalization of communities and businesses',
        'description_en' => 'Supporting digital tools for efficient operations of communities, businesses, and organizations.',
        'description_uk' => 'Підтримка цифрових інструментів для ефективної роботи громад, підприємств і організацій.',
        'image' => '/activity-images/people-activity.png',
        ],


        [
        'title_uk' => 'Інновації та стартапи',
        'title_en' => 'Innovations and startups',
        'description_en' => 'Supporting the creation, growth, and implementation of innovative projects and startups.',
        'description_uk' => 'Сприяння створенню, розвитку та впровадженню інноваційних проєктів і стартапів.',
        'image' => '/activity-images/rocket.png',
        ],
    ];
    
      foreach($activities as $activity){
        ActivityArea::create($activity);
    }

    }

  


    }
