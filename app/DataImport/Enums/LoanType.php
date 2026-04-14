<?php

declare(strict_types=1);

namespace App\DataImport\Enums;

use App\Nodifi\Enum\Values\LoanType as NodifiLoanType;

final class LoanType
{
    private const array MAP = [
        'asset finance' => 'assetFinance',
        'property finance' => 'propertyFinance',
        'unsecured' => 'unsecured',
        'novated lease' => 'novatedLease',
    ];

    public static function toNodifi(?string $value): ?NodifiLoanType
    {
        if (blank($value)) {
            return null;
        }

        $normalised = strtolower(trim($value));

        $key = self::MAP[$normalised] ?? null;

        if (is_null($key)) {
            return null;
        }

        return NodifiLoanType::$key();
    }
}
