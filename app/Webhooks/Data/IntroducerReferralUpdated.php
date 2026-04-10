<?php

declare(strict_types=1);

namespace App\Webhooks\Data;

use App\Attributes\Webhook;
use App\Data\Data;
use App\Enums\Platform;
use App\IntroducerApi\Http\Responses\ReferralResponse;
use App\Models\Application\Application;
use App\Webhooks\Enums\WebhookEventType;
use App\Webhooks\Enums\WebhookResource;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Ramsey\Uuid\UuidInterface;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;

#[Webhook(
    name: 'referral.updated',
    method: 'POST',
    description: 'Referral - Updated',
    tags: 'Referrals',
    platform: Platform::IntroducerPortal
)]
final class IntroducerReferralUpdated extends Data
{
    private function __construct(
        /**
         * Unique identifier for this webhook event
         *
         * @example 550e8400-e29b-41d4-a716-446655440000
         */
        public string $webhookId,

        /**
         * The resource type that triggered this webhook
         *
         * @example Referral
         */
        public WebhookResource $resource,

        /**
         * The id of the resource
         *
         * @example 399723570568724480
         */
        public string $id,

        /**
         * The type of event that occurred
         *
         * @example Updated
         */
        public WebhookEventType $type,

        /**
         * Timestamp when this webhook event was created
         *
         * @example 2024-01-15T10:30:00+00:00
         */
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public CarbonInterface $createdAt,

        /**
         * The url to fetch the resource
         */
        public string $url,

        /**
         * The referral data payload containing all referral details
         */
        public ReferralResponse $data,
    ) {}

    public static function make(UuidInterface $uuid, Application $application): self
    {
        return new self(
            webhookId: $uuid->toString(),
            resource: WebhookResource::Referral,
            id: $application->id,
            type: WebhookEventType::Updated,
            createdAt: Date::now(),
            url: route('introducer.referrals.show', $application),
            data: ReferralResponse::make($application)
        );
    }
}
