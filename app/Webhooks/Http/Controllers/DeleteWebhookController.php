<?php

declare(strict_types=1);

namespace App\Webhooks\Http\Controllers;

use App\Models\Webhooks\WebhookSubscription;
use App\Webhooks\Http\Requests\DeleteWebhookRequest;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\PathParameter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

#[Group('Webhooks')]
#[PathParameter(
    name: 'webhook',
    description: 'Webhook ID from register webhook response',
    required: true,
    type: 'string',
    format: 'snowflake',
    example: '882623126879113216'
)]
class DeleteWebhookController
{
    /**
     * Unregister a Webhook.
     */
    public function __invoke(DeleteWebhookRequest $request, WebhookSubscription $subscription): JsonResponse
    {
        $subscription->deleteOrFail();

        return response()->json(status: Response::HTTP_NO_CONTENT);
    }
}
