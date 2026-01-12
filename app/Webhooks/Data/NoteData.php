<?php

declare(strict_types=1);

namespace App\Webhooks\Data;

use App\Models\Application\Note;
use App\Webhooks\Enums\WebhookEventType;
use App\Webhooks\Enums\WebhookResource;
use Illuminate\Support\Facades\Date;
use Ramsey\Uuid\UuidInterface;

final class NoteData extends WebhookData
{
    public static function created(UuidInterface $uuid, Note $note): self
    {
        return new self(
            id: $uuid->toString(),
            resource: WebhookResource::Note,
            type: WebhookEventType::Created,
            createdAt: Date::now(),
            data: [
                'id' => $note->id,
                'referral_id' => $note->application?->guid,
                'url' => route('client.referrals.notes.show', [
                    'referral' => $note->application?->guid,
                    'brokerNote' => $note->id,
                ]),
            ]
        );
    }
}
