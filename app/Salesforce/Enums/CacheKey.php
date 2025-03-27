<?php

declare(strict_types=1);

namespace App\Salesforce\Enums;

enum CacheKey: string
{
    case NodifiCrmAccessToken = 'salesforce:nodificrm:access_token';
}
