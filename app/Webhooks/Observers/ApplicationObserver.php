<?php

declare(strict_types=1);

namespace App\Webhooks\Observers;

use App\Models\Application\Application;
use App\Models\Webhooks\WebhookSubscription;
use App\Webhooks\Concerns\DispatchesWebhook;
use App\Webhooks\Data\MyCrmApplicationUpdated;
use App\Webhooks\Data\ReferralChanged;
use Ramsey\Uuid\UuidInterface;

class ApplicationObserver
{
    /**
     * @use DispatchesWebhook<\App\Models\Application\Application>
     */
    use DispatchesWebhook;

    public function updated(Application $application): void
    {
        WebhookSubscription::whereNull('group_id')
            ->when($application->isReferral(), function ($query) use ($application) {
                if (! $application->referredBy?->defaultGroup) {
                    return;
                }

                $query->orWhere('group_id', $application->referredBy->defaultGroup->id);
            })
            ->active()
            ->each(function (WebhookSubscription $webhookSubscription) use ($application) {
                // This is the MyCRM subscription so we send everything here
                if (is_null($webhookSubscription->group_id)) {
                    $this->dispatchWebhook(
                        subscription: $webhookSubscription,
                        payloadFactory: fn () => MyCrmApplicationUpdated::fromApplication($application)
                    );

                    // Bail out early, we don't want to send a second payload for MyCRM.
                    return;
                }

                // If the application is a referral
                if ($application->isReferral()) {
                    $this->dispatchWebhook(
                        subscription: $webhookSubscription,
                        payloadFactory: fn (UuidInterface $uuid) => ReferralChanged::referralUpdated($uuid, $application),
                    );
                }
            });
    }
}
