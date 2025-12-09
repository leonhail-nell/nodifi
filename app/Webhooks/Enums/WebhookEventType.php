<?php

declare(strict_types=1);

namespace App\Webhooks\Enums;

enum WebhookEventType: string
{
    case Created = 'created';

    case Updated = 'updated';

    case Deleted = 'deleted';
}
