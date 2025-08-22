<?php

namespace App\Models;

use App\Observers\WebhookObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read string $secret_key
 */
#[ObservedBy([WebhookObserver::class])]
class Webhook extends Model
{
    /**
     * @use HasFactory<\Database\Factories\WebhookFactory>
     */
    use HasFactory;

    protected $fillable = ['url', 'description', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'unique_id';
    }

    /**
     * @return HasMany<WebhookSecret, $this>
     */
    public function secrets(): HasMany
    {
        return $this->hasMany(WebhookSecret::class, 'webhook_id');
    }

    /**
     * @return Attribute<string, void>
     */
    public function secretKey(): Attribute
    {
        return Attribute::make(get: function () {
            return $this->secrets()
                ->notExpired()
                ->latest('id')
                ->first()
                ->key;
        });
    }

    public function generateSecret(): void
    {
        $this->secrets()->create([
            'key' => 'whsec_' . str()->password(32, symbols: false),
        ]);
    }

    public function signPayload(mixed $payload): string
    {
        if (is_null($payload)) {
            $payload = [];
        } else {
            $payload = is_array($payload) ? $payload : [$payload];
        }

        $timestamp = time();
        $payload   = json_encode($payload);

        $signedPayload = "{$timestamp}.{$payload}";

        $signature = hash_hmac('sha256', $signedPayload, $this->secret_key);

        return "t={$timestamp},v1={$signature}";
    }

    /**
     * @param  Builder<Webhook>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * @return HasMany<WebhookConversation, $this>
     */
    public function conversations(): HasMany
    {
        return $this->hasMany(WebhookConversation::class, 'webhook_id');
    }
}
