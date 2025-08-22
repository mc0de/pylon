<?php

use App\Http\Controllers\Api\V1\CatController;
use App\Http\Controllers\Api\V1\WallpaperController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group([
    'middleware' => 'auth:sanctum',
    'prefix'     => 'v1',
], function () {
    Route::get('/cats', [CatController::class, 'index'])
        ->name('cat.index');

    Route::get('/wallpapers', [WallpaperController::class, 'index'])
        ->name('wallpaper.index');
});
