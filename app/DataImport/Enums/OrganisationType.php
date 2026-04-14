<?php

declare(strict_types=1);

namespace App\DataImport\Enums;

use App\Nodifi\Enum\Kinds\Business;

final class OrganisationType
{
    private const array MAP = [
        'company' => 'company',
        'partnership' => 'partnership',
        'trust' => 'trust',
    ];

    public static function toKind(?string $value): ?Business
    {
        if (blank($value)) {
            return null;
        }

        $key = self::MAP[strtolower(trim($value))] ?? null;

        if (is_null($key)) {
            return null;
        }

        return Business::$key();
    }
}
