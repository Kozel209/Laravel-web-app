<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Spatie\Sitemap\Tags\Url;
use App\Models\News;
use Spatie\Sitemap\Sitemap;

#[Signature('app:generate-sitemap')]
#[Description('Генерація карти сайту (Sitemap.xml) для SEO')]
class GenerateSitemap extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Початок генерації Sitemap...');

        // Створюємо екземпляр сітмапу
        $sitemap = Sitemap::create();

        
        $locales = ['uk', 'en'];

        foreach ($locales as $locale) {
            
        
            $sitemap->add(
                Url::create(route('home', ['locale' => $locale]))
                    ->setPriority(1.0)                             // Найвищий пріоритет
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY) // Оновлюється щодня
                    ->setLastModificationDate(now())                // Дата останньої зміни — зараз
            );

      
            $sitemap->add(
                Url::create(route('news', ['locale' => $locale]))
                    ->setPriority(0.9)                            
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY) 
                    ->setLastModificationDate(now())
            );

          
           
            foreach (News::cursor() as $news) {
                $sitemap->add(
                    Url::create(route('news-show', [
                        'locale' => $locale,
                        'slug'   => $news->slug
                    ]))
                    ->setPriority(0.7)                               
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)  
                    ->setLastModificationDate($news->updated_at ?? $news->created_at ?? now())
                );
            }
        }

        
        $sitemap->writeToFile(public_path('sitemap.xml'));

        $this->info('Sitemap успішно згенеровано у папку public!');
    }
}