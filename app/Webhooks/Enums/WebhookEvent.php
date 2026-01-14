<?php

declare(strict_types=1);

namespace App\Webhooks\Enums;

enum WebhookEvent: string
{
    case ReferralUpdated = 'referral.updated';

    case NoteCreated = 'note.created';

    case LeadCreated = 'lead.created';
}
