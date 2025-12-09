<?php

declare(strict_types=1);

namespace App\Webhooks\Enums;

enum WebhookEvent: string
{
    case ReferralUpdated = 'referrals.updated';

    case NoteCreated = 'notes.created';
}
