<?php

declare(strict_types=1);

namespace App\ExternalApi\Enums;

enum PartnerScopes: string
{
    case Create = 'partners:store';
}
