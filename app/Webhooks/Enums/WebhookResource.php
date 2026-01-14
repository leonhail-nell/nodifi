<?php

declare(strict_types=1);

namespace App\Webhooks\Enums;

enum WebhookResource: string
{
    case Referral = 'referral';

    case Note = 'note';

    case Application = 'application';

    case Individual = 'individual';

    case Organisation = 'organisation';

    case Lead = 'lead';
}
