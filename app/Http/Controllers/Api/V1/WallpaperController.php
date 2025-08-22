<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\WallpapersFetched;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Wallpaper;

class WallpaperController extends Controller
{
    public function index()
    {
        $response = Wallpaper::recent();

        event(new WallpapersFetched);

        // do your business logic

        return $response->json();
    }
}
