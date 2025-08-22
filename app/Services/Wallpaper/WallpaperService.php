<?php

namespace App\Services\Wallpaper;

use Illuminate\Http\Client\PendingRequest as Client;
use Illuminate\Http\Client\Response;

/**
 * @property-read Client $client
 */
class WallpaperService
{
    public const API_URL = 'https://bing.davidlun.com/api/v1';

    protected Client $httpClient;

    protected int $retrySleepMs = 1000;

    protected bool $debug = false;

    public function __construct(Client $httpClient)
    {
        $this->httpClient = $httpClient;
    }

    public function recent(array $filters = []): Response
    {
        $query = array_merge([
            'page'    => 1,
            'perPage' => 5,
        ], $filters);

        return $this->client->withQueryParameters($query)->get('/wallpapers');
    }

    public function debug(bool $value = true)
    {
        $this->debug = $value;

        return $this;
    }

    public function __get(string $key): ?Client
    {
        if ($key === 'client') {
            return clone $this->httpClient;
        }

        return null;
    }
}
