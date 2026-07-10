<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Category;
use League\Uri\Builder;
use Illuminate\Support\Facades\View;

use function Laravel\Prompts\search;

class NewsController extends Controller
{
    public function getNews(Request $request){
        //Get all category
        $categories = Category::select('id', 'title_uk', 'title_en')->get();
        
        //Get all news
        $query = News::select('id', 'title_en', 'image', 'title_uk', 'description_en', 'description_uk', 'content_uk', 'content_en', 'image', 'publishead_at', 'slug_uk', 'slug_en', 'main_news')->publishead();

        //Call filter
        $this->applyFiltesrs($query, $request);

        // Pagination
        $news = $query -> paginate(6)->withQueryString();

        return view('static.news', compact('news', 'categories'));
    }


       private function applyFiltesrs($query, Request $request): void{
            //Get all news where category_id == request
            if ($request -> filled('category_id')){
            $query -> where('category_id', $request->category_id);
            }

            // Search with fulltext index
            if ($request -> filled('search')){
            $query -> whereFullText(['title_uk', 'description_uk', 'content_uk', 'title_en', 'description_en', 'content_en'], $request -> input('search'));
        

       }
    }



    public function showNews(string $locale, string $slug ){
    // return detail news with slug locale or get 404
    
      $field = app()->getLocale() === 'en'
        ? 'slug_en'
        : 'slug_uk';

    $newsItem = News::select('id', 'title_en', 'image', 'title_uk', 'description_en', 'description_uk', 'content_uk', 'content_en', 'image', 'publishead_at', 'slug_uk', 'slug_en', 'main_news')->where($field, $slug)->firstOrFail();

    return view('static.news-show', compact('newsItem'));

}

       }







 