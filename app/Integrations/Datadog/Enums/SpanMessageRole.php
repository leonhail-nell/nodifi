<?php

declare(strict_types=1);

namespace App\Integrations\Datadog\Enums;

enum SpanMessageRole: string
{
    case User = 'user';

    case Assistant = 'assistant';
}
