<?php

namespace App\Listeners;

use App\Models\Webhooks\WebhookNotification;
use App\Models\Webhooks\WebhookSubscription;
use App\Webhooks\DataTransferObjects\Webhook;
use App\Webhooks\ShouldSendWebhooks;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Events\Dispatcher;
use Spatie\WebhookServer\Events\WebhookCallEvent;
use Spatie\WebhookServer\Events\WebhookCallFailedEvent;
use Spatie\WebhookServer\Events\WebhookCallSucceededEvent;
use Spatie\WebhookServer\WebhookCall;

class WebhookEventSubscriber
{
    public function handleWebhook(ShouldSendWebhooks $event): void
    {
        WebhookSubscription::active()->whereHas('events', function (Builder $query) use ($event) {
            $query->where('name', $event->eventName);
        })->each(function (WebhookSubscription $webhookSubscription) use ($event) {
            WebhookCall::create()
                ->url($webhookSubscription->url)
                ->payload(Webhook::fromEvent($event)->toArray())
                ->useSecret($webhookSubscription->signing_key)
                ->meta(['subscription_id' => $webhookSubscription->id])
                ->dispatch();
        });
    }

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
            ShouldSendWebhooks::class => 'handleWebhook',
            WebhookCallSucceededEvent::class => 'handleWebhookCallEvent',
            WebhookCallFailedEvent::class => 'handleWebhookCallEvent',
        ];
    }
}
