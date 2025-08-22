<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Symfony\Component\HttpFoundation\Response as SResponse;

class WebhookConversation extends Model
{
    use Prunable;

    protected $fillable = [
        'webhook_id',
        'notification_id',
        'http_status',
        'exception_code',
        'request_body',
        'response_body',
    ];

    protected $casts = [
        'request_body'  => 'array',
        'response_body' => 'array',
    ];

    /**
     * @return Attribute<string, void>
     */
    public function httpPhrase(): Attribute
    {
        return Attribute::make(get: function () {
            if (! $this->http_status) {
                return 'Failed to connect to remote host';
            }

            if ($this->http_status === 419) {
                return 'Page Expired';
            }

            return SResponse::$statusTexts[$this->http_status] ?? 'Unknown code';
        });
    }

    /**
     * @return BelongsTo<Webhook, $this>
     */
    public function webhook(): BelongsTo
    {
        return $this->belongsTo(Webhook::class, 'webhook_id');
    }

    /**
     * @return BelongsTo<Notification, $this>
     */
    public function notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class, 'notification_id');
    }

    /**
     * @param  Builder<WebhookConversation>  $query
     */
    public function scopeRecent(Builder $query): void
    {
        $query->where('created_at', '>=', now()->subWeek());
    }

    /**
     * @return Builder<WebhookConversation>
     */
    public function prunable(): Builder
    {
        return static::where('created_at', '<=', now()->subMonth());
    }
}
