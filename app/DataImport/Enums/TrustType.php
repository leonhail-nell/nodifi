<?php

declare(strict_types=1);

namespace App\DataImport\Enums;

use App\Enums\TrustType as AppTrustType;

final class TrustType
{
    private const array MAP = [
        'discretionary trust' => AppTrustType::DiscretionaryTrust,
        'unit trust' => AppTrustType::UnitTrust,
        'trust - other' => AppTrustType::TrustOther,
    ];

    public static function fromLabel(?string $value): ?AppTrustType
    {
        if (blank($value)) {
            return null;
        }

        return self::MAP[strtolower(trim($value))] ?? null;
    }
}
