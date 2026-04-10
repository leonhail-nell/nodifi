<?php

declare(strict_types=1);

namespace App\Webhooks\Observers;

use App\Models\Application\Application;
use App\Models\Webhooks\WebhookSubscription;
use App\Webhooks\Concerns\DispatchesWebhook;
use App\Webhooks\Data\IntroducerReferralUpdated;
use App\Webhooks\Data\MyCrmApplicationUpdated;
use App\Webhooks\Data\ReferralUpdated;
use App\Webhooks\Enums\WebhookEvent;
use Ramsey\Uuid\UuidInterface;

class ApplicationObserver
{
    /**
     * @use DispatchesWebhook<\App\Models\Application\Application>
     */
    use DispatchesWebhook;

    public function updated(Application $application): void
    {
        // Only dispatch webhooks if the application was actually changed
        if (! $application->wasChanged()) {
            return;
        }

        // Handle referral updated webhooks for AFX and Introducer Portal platforms
        if ($application->isReferral() && $application->referredBy?->defaultGroup) {
            $isIntroducerReferral = $application->lead?->form?->isIntroducerPortalTickFlick() ?? false;
            $payloadClass = $isIntroducerReferral
                ? IntroducerReferralUpdated::class
                : ReferralUpdated::class;

            WebhookSubscription::where('group_id', $application->referredBy->defaultGroup->id)
                ->active()
                ->forEvent(WebhookEvent::ReferralUpdated->value)
                ->each(function (WebhookSubscription $webhookSubscription) use ($application, $payloadClass) {
                    $this->dispatchWebhook(
                        subscription: $webhookSubscription,
                        payloadFactory: fn (UuidInterface $uuid) => $payloadClass::make($uuid, $application),
                    );
                });
        }

        // Handle MyCRM webhook subscriptions (filter for applications.updated event)
        WebhookSubscription::whereNull('group_id')
            ->active()
            ->forEvent('applications.updated')
            ->each(function (WebhookSubscription $webhookSubscription) use ($application) {
                $this->dispatchWebhook(
                    subscription: $webhookSubscription,
                    payloadFactory: fn () => MyCrmApplicationUpdated::fromApplication($application)
                );
            });
    }
}
