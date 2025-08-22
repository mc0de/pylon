<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Notification extends Model
{
    use Prunable;

    protected $fillable = ['unique_id', 'type'];

    /**
     * @return HasMany<WebhookConversation, $this>
     */
    public function conversations(): HasMany
    {
        return $this->hasMany(WebhookConversation::class, 'notification_id');
    }

    /**
     * @return Builder<Notification>
     */
    public function prunable(): Builder
    {
        return static::where('created_at', '<=', now()->subMonth());
    }
}
