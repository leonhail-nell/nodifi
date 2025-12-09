<?php

declare(strict_types=1);

namespace App\Webhooks\Http\Controllers;

use App\Models\Webhooks\WebhookSubscription;
use App\Webhooks\Http\Requests\RegisterWebhookRequest;
use App\Webhooks\Http\Resources\Webhook;
use Dedoc\Scramble\Attributes\Group;

#[Group('Webhooks')]
class RegisterWebhookController
{
    /**
     * Register a Webhook
     */
    public function __invoke(RegisterWebhookRequest $request): Webhook
    {
        $subscription = WebhookSubscription::create([
            'group_id' => $request->group()?->id,
            'user_id' => $request->user()?->id,
            'url' => $request->validated('url'),
            'signing_key' => $request->validated('signing_key'),
            'events' => $request->validated('events'),
            'active' => true,
        ]);

        return Webhook::make($subscription);
    }
}
