<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebhookSecret extends Model
{
    protected $fillable = ['key', 'expires_at'];

    protected $casts = [
        'expires_at' => 'timestamp',
    ];

    /**
     * @return BelongsTo<Webhook, $this>
     */
    public function webhook(): BelongsTo
    {
        return $this->belongsTo(Webhook::class, 'webhook_id');
    }

    /**
     * @param  Builder<WebhookSecret>  $query
     */
    public function scopeNotExpired(Builder $query): void
    {
        $query->where(function ($q) {
            $q->where('expires_at', null)
                ->orWhere('expires_at', '>', now());
        });
    }
}
