<?php

namespace App\Observers;

use App\Models\Webhook;

class WebhookObserver
{
    public function creating(Webhook $webhook): void
    {
        $webhook->unique_id = 'we_' . str()->password(24, symbols: false);
    }

    public function created(Webhook $webhook): void
    {
        $webhook->generateSecret();
    }
}
