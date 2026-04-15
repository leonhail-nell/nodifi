<?php

declare(strict_types=1);

namespace App\Webhooks\Concerns;

use App\Models\Model;
use App\Models\Webhooks\WebhookSubscription;
use App\Webhooks\Observers\ConditionalWebhookObserver;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Ramsey\Uuid\UuidInterface;
use Spatie\WebhookServer\WebhookCall;

/**
 * @template T of \App\Models\Model
 */
trait DispatchesWebhook
{
    /**
     * @param  callable(UuidInterface): Arrayable  $payloadFactory
     * @param  T|null  $model
     */
    private function dispatchWebhook(WebhookSubscription $subscription, callable $payloadFactory, ?Model $model = null): void
    {
        if ($this instanceof ConditionalWebhookObserver && $model && $this->shouldDispatch($model) === false) {
            Log::warning('Webhook not dispatched', [
                'subscription' => $subscription,
                'model' => $model->id,
                'observer' => static::class,
            ]);

            return;
        }

        $uuid = Str::orderedUuid();

        WebhookCall::create()
            ->uuid($uuid->toString())
            ->url($subscription->url)
            ->useSecret($subscription->signing_key)
            ->meta(['subscription_id' => $subscription->id])
            ->payload($payloadFactory($uuid)->toArray())
            ->dispatch();
    }
}
