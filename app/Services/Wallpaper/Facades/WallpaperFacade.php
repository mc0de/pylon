<?php

namespace App\Services\Wallpaper\Facades;

use App\Services\Wallpaper\WallpaperService;
use Illuminate\Support\Facades\Facade;

class WallpaperFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return WallpaperService::class;
    }
}
