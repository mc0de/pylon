<?php

namespace App\Events;

interface WebhookEvent
{
    public function getEventIdentifier(): string;

    public function getEventType(): string;

    public function createNotificationModel(): void;

    /**
     * @return array<string, string>
     */
    public function getPayload(): array;
}
