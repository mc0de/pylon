<?php

namespace App\Services\Wallpaper;

use App\Services\Wallpaper\Facades\WallpaperFacade;
use Illuminate\Foundation\AliasLoader;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\ServiceProvider;

class WallpaperServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $loader = AliasLoader::getInstance();
        $loader->alias('Wallpaper', WallpaperFacade::class);

        $this->app->singleton(WallpaperService::class, function (Application $app) {
            /**
             * If service has some credentials retrieve, validate
             * and inject into client there.
             */

            // $config = config('services.wallpaper', []);
            // $params = ['account_id', 'token'];

            // foreach ($params as $param) {
            //     if (empty(data_get($config, $param))) {
            //         throw new WallpaperServiceException("{$param} missing from the provided configuration. Please add your application {$param}.");
            //     }
            // }

            return new WallpaperService(
                Http::baseUrl(WallpaperService::API_URL)
                    ->withOptions(['debug' => false])
                    // ->withQueryParameters([
                    //     'account_id' => $config['account_id'],
                    //     'token'      => $config['token'],
                    // ])
                    ->timeout(30)
                    ->retry(3, 1000)
            );
        });
    }
}
