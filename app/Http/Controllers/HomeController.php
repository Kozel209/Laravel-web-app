<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use App\Models\Possibility;
use App\Models\ActivityArea;

class HomeController extends Controller
{
    public function home(){
        
        $activityAreas = ActivityArea::all();
        $possobilities = Possibility::all();
        $lastNews = News::latest()->take(3)->get();
        $news = News::all();

        return view('static.home', compact('possobilities', 'news', 'lastNews', 'activityAreas'));
    }

    }
    

