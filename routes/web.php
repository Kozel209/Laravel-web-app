<?php

use App\Http\Controllers\BasicController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


Route::prefix('{locale}')
    ->where(['locale' => 'uk|en'])
    ->middleware('setLocale')
    ->group(function () {
        Route::get('/',[HomeController::class, 'home'])->name('home');
    
        Route::get('/news', [NewsController::class, 'getNews'])->name('news');
        Route::get('/news/{slug}', [NewsController::class, 'showNews'])->name('news-show');
    });

    Route::redirect('/', '/uk');







