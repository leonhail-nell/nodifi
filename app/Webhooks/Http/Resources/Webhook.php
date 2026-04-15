<?php

declare(strict_types=1);

namespace App\Webhooks\Http\Resources;

use App\Models\Webhooks\WebhookSubscription;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin WebhookSubscription
 */
class Webhook extends JsonResource
{
    public function toArray($request): array
    {
        return [
            /**
             * The id of the webhook
             *
             * @var int
             *
             * @example 387015028766502912
             */
            'id' => $this->id,

            /**
             * The owning user id of the webhook
             *
             * @var int
             *
             * @example 387015025037766656
             */
            'userId' => $this->user_id,

            /**
             * The owning group id webhook created
             *
             * @var int
             *
             * @example 387015027390771200
             */
            'groupId' => $this->group_id,

            /**
             * The events this webhook is subscribed to
             *
             * @var int
             *
             * @example ["applications.updated"]
             */
            'events' => $this->events,

            /**
             * The url this webhook will send calls to
             *
             * @var int
             *
             * @example https://example.com/webhook
             */
            'url' => $this->url,
        ];
    }
}
