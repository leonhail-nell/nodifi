<?php

declare(strict_types=1);

namespace App\Webhooks\Data;

use App\Attributes\Webhook;
use App\Data\Data;
use App\Enums\Platform;
use App\Models\Application\Note;
use App\ReferralHubs\Http\Responses\ReferralNoteResponse;
use App\Webhooks\Enums\WebhookEventType;
use App\Webhooks\Enums\WebhookResource;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Ramsey\Uuid\UuidInterface;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;

#[
    Webhook(
        name: 'note.created',
        method: 'POST',
        description: 'Note - Created',
        tags: 'Referrals',
        platform: Platform::Afx
    ),
    Webhook(
        name: 'note.created',
        method: 'POST',
        description: 'Note - Created',
        tags: 'Applications',
        platform: Platform::Nodifi
    )
]
final class NoteCreated extends Data
{
    private function __construct(
        /**
         * Unique identifier for this webhook event
         *
         * @var string
         *
         * @example 550e8400-e29b-41d4-a716-446655440000
         */
        public string $webhookId,

        /**
         * The resource type that triggered this webhook
         *
         * @var string
         *
         * @example Note
         *
         * @const
         *
         * @phpstan-ignore property.phpDocType
         */
        public WebhookResource $resource,

        /**
         * The id of the resource
         *
         * @var string
         *
         * @example 399723570568724480
         */
        public string $id,

        /**
         * The type of event that occurred
         *
         * @var string
         *
         * @example Created
         *
         * @const
         *
         * @phpstan-ignore property.phpDocType
         */
        public WebhookEventType $type,

        /**
         * Timestamp when this webhook event was created
         *
         * @var CarbonInterface
         *
         * @example 2024-01-15T10:30:00+00:00
         */
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public CarbonInterface $createdAt,

        /**
         * The url to fetch the resource
         *
         * @var string
         *
         * @const
         */
        public string $url,

        /**
         * The referral data payload containing all referral details
         *
         * @var ReferralNoteResponse
         */
        public ReferralNoteResponse $data,
    ) {}

    public static function make(UuidInterface $uuid, Note $note): self
    {
        return new self(
            webhookId: $uuid->toString(),
            resource: WebhookResource::Note,
            id: $note->id,
            type: WebhookEventType::Created,
            createdAt: Date::now(),
            url: route('client.referrals.notes.show', [$note->application, $note]),
            data: ReferralNoteResponse::make($note)
        );
    }
}
