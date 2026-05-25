<?php

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::middleware(['resolve.site'])->group(function () {
    Route::get('/', [FrontendController::class, 'home']);
    Route::get('/post/{slug}', [FrontendController::class, 'post']);
    Route::get('/category/{slug}', [FrontendController::class, 'category']);
    Route::get('/sitemap.xml', [SeoController::class, 'sitemap']);
    Route::get('/robots.txt', [SeoController::class, 'robots']);
    Route::get('/{slug}', [FrontendController::class, 'page']);
});
