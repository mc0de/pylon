<?php

namespace App\Listeners;

use App\Events\WallpapersFetched;
use App\Jobs\SendWebhookNotification;
use App\Models\Webhook;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Events\Dispatcher;
use Illuminate\Queue\InteractsWithQueue;

class WallpaperEventSubscriber implements ShouldQueue
{
    use InteractsWithQueue;

    public function handleWallpapersFetched(WallpapersFetched $event): void
    {
        $webhooks = Webhook::active()->get();

        foreach ($webhooks as $webhook) {
            SendWebhookNotification::dispatch($webhook, $event);
        }
    }

    /**
     * Register the listeners for the subscriber.
     */
    public function subscribe(Dispatcher $events): array
    {
        return [
            WallpapersFetched::class => 'handleWallpapersFetched',
        ];
    }
}
