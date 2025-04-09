<?php

namespace App\Listeners;

use App\Models\Webhooks\WebhookNotification;
use Illuminate\Events\Dispatcher;
use Spatie\WebhookServer\Events\WebhookCallEvent;
use Spatie\WebhookServer\Events\WebhookCallFailedEvent;
use Spatie\WebhookServer\Events\WebhookCallSucceededEvent;

class WebhookEventSubscriber
{
    public function handleWebhookCallEvent(WebhookCallEvent $event): void
    {
        WebhookNotification::create([
            'subscription_id' => data_get($event, 'meta.subscription_id'),
            'webhook_url' => $event->webhookUrl,
            'payload' => $event->payload,
            'headers' => $event->headers,
            'meta' => $event->meta,
            'tags' => $event->tags,
            'attempt' => $event->attempt,
            'response' => (string) $event->response->getBody(),
            'error_type' => $event->errorType,
            'error_message' => $event->errorMessage,
            'uuid' => $event->uuid,
        ]);
    }

    public function subscribe(Dispatcher $events): array
    {
        return [
            WebhookCallSucceededEvent::class => 'handleWebhookCallEvent',
            WebhookCallFailedEvent::class => 'handleWebhookCallEvent',
        ];
    }
}
