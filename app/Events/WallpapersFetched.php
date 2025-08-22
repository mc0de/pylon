<?php

namespace App\Events;

use App\Models\Notification;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class WallpapersFetched implements WebhookEvent
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public string $id;

    public string $type;

    /**
     * Create a new event instance.
     */
    public function __construct()
    {
        $this->id = 'evt_' . str()->password(24, symbols: false);

        $this->type = 'wallpaper.fetched';

        $this->createNotificationModel();
    }

    public function createNotificationModel(): void
    {
        Notification::create([
            'unique_id' => $this->id,
            'type'      => $this->type,
        ]);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }

    public function getEventIdentifier(): string
    {
        return $this->id;
    }

    public function getEventType(): string
    {
        return $this->type;
    }

    public function getPayload(): array
    {
        return [
            'id'   => $this->getEventIdentifier(),
            'type' => $this->getEventType(),
        ];
    }
}
