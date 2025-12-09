<?php

declare(strict_types=1);

namespace App\Webhooks\Data;

use App\Models\Application\Application;
use App\Webhooks\Enums\WebhookEventType;
use App\Webhooks\Enums\WebhookResource;
use Illuminate\Support\Facades\Date;
use Ramsey\Uuid\UuidInterface;

final class ReferralData extends WebhookData
{
    public static function created(UuidInterface $uuid, Application $application): self
    {
        return new self(
            id: $uuid->toString(),
            resource: WebhookResource::Referral,
            type: WebhookEventType::Created,
            createdAt: Date::now(),
            data: [
                'id' => $application->guid,
                'url' => route('client.referrals.get', ['referral' => $application->guid]),
            ]
        );
    }

    public static function updated(UuidInterface $uuid, Application $application): self
    {
        return new self(
            id: $uuid->toString(),
            resource: WebhookResource::Referral,
            type: WebhookEventType::Updated,
            createdAt: Date::now(),
            data: [
                'id' => $application->guid,
                'url' => route('client.referrals.get', ['referral' => $application->guid]),
            ]
        );
    }
}
