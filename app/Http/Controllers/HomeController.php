<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use App\Models\Possibility;
use App\Models\ActivityArea, App\Models\Slide;


class HomeController extends Controller
{   

    public function home(Request $request){
        // Get all activity areas
        $activityAreas = ActivityArea::select('id', 'image', 'title_en', 'title_uk', 'description_en', 'description_uk')->get();
        // Get all possibility
        $possobilities = Possibility::select('id', 'image','description_en', 'description_uk')->get();
        // Get last news
        $lastNews = News::select('id', 'title_en', 'image', 'title_uk', 'description_en', 'description_uk', 'content_uk', 'content_en', 'image', 'publishead_at', 'slug_uk', 'slug_en', 'main_news')->publishead()->main()->latest()->take(3)->get();

        $slides = Slide::select('id', 'image', 'title_en', 'title_uk')->get();
        

        return view('static.home', compact('possobilities',  'lastNews', 'activityAreas', 'slides'));
    }

    }



