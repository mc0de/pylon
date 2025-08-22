<?php

namespace App\Jobs;

use App\Events\WebhookEvent;
use App\Models\Notification;
use App\Models\Webhook;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

class SendWebhookNotification implements ShouldQueue
{
    use Queueable;

    public Webhook $webhook;

    public WebhookEvent $event;

    /**
     * Create a new job instance.
     */
    public function __construct(Webhook $webhook, WebhookEvent $event)
    {
        $this->onQueue('webhooks');

        $this->webhook = $webhook;
        $this->event   = $event;
    }

    /**
     * @return array<int>
     */
    public function backoff(): array
    {
        // If event is sent every hour most effective tries count is 4
        return [
            30, // 30 seconds
            120, // 2 minutes
            600, // 10 minutes
            3600, // 1 hour
            14400, // 4 hours
            86400, // 1 day
            259200, // 3 days
        ];
    }

    public function handle(): void
    {
        try {
            $payload = $this->event->getPayload();

            $response = Http::createPendingRequest()
                ->asJson()
                ->acceptJson()
                ->withHeader('Pylon-Signature', $this->webhook->signPayload($payload))
                ->post($this->webhook->url, $payload)
                ->throw();

            $this->storeConversation($response->json() ?? $response->body(), httpStatus: $response->status());
        } catch (\Exception $e) {
            if ($e instanceof RequestException) {
                $this->storeConversation($e->response->json() ?? $e->response->body(), httpStatus: $e->response->status());

                throw $e;
            }

            $this->storeConversation($e->getMessage(), exceptionCode: $e->getCode());

            throw $e;
        }
    }

    protected function storeConversation(
        mixed $body, ?int $httpStatus = null, ?int $exceptionCode = null
    ): void {
        $notification = Notification::where('unique_id', $this->event->getEventIdentifier())
            ->firstOrFail();

        $this->webhook->conversations()
            ->create([
                'notification_id' => $notification->id,
                'http_status'     => $httpStatus,
                'exception_code'  => $exceptionCode,
                'request_body'    => $this->event->getPayload(),
                'response_body'   => Arr::wrap($body),
            ]);
    }
}
