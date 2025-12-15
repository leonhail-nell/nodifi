<?php

declare(strict_types=1);

namespace App\ExternalApi\Enums;

enum ApplicationScopes: string
{
    case Read = 'applications:read';
}
