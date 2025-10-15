<?php

declare(strict_types=1);

namespace App\Salesforce\Enums;

use InvalidArgumentException;

enum CacheKey: string
{
    case NodifiCrmAccessToken = 'salesforce:nodificrm:access_token';

    case PspAccessToken = 'salesforce:psp:access_token';

    public static function forInstance(string $instance): self
    {
        return match ($instance) {
            'nodificrm' => self::NodifiCrmAccessToken,
            'psp' => self::PspAccessToken,
            default => throw new InvalidArgumentException("Unknown Salesforce instance: {$instance}"),
        };
    }
}
