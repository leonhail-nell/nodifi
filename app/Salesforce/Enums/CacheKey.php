<?php

declare(strict_types=1);

namespace App\Salesforce\Enums;

use InvalidArgumentException;

enum CacheKey: string
{
    case NodifiCrmCredentials = 'salesforce:nodificrm:credentials';

    case PspCredentials = 'salesforce:psp:credentials';

    public static function forInstance(string $instance): self
    {
        return match ($instance) {
            'nodificrm' => self::NodifiCrmCredentials,
            'psp' => self::PspCredentials,
            default => throw new InvalidArgumentException("Unknown Salesforce instance: {$instance}"),
        };
    }
}
