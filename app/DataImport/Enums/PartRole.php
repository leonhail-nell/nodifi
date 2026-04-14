<?php

declare(strict_types=1);

namespace App\DataImport\Enums;

use App\Nodifi\Enum\Kinds\Part;

final class PartRole
{
    private const array MAP = [
        'applicant' => 'applicant',
        'guarantor' => 'guarantor',
        'director' => 'director',
        'beneficial owner' => 'beneficialOwner',
        'trustee' => 'trustee',
        'partner' => 'partner',
        'non-borrowing spouse' => 'nonBorrowingSpouse',
        'key contact' => 'keyContact',
        'solicitor' => 'solicitor',
        'accountant' => 'accountant',
    ];

    public static function toKind(?string $value): ?Part
    {
        if (blank($value)) {
            return null;
        }

        $key = self::MAP[strtolower(trim($value))] ?? null;

        if (is_null($key)) {
            return null;
        }

        return Part::$key();
    }
}
