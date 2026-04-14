<?php

declare(strict_types=1);

namespace App\DataImport\Enums;

final class Gender
{
    private const array MAP = [
        'male' => 'Male',
        'female' => 'Female',
        'other' => 'Other',
    ];

    public static function toNodifiValue(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        return self::MAP[strtolower(trim($value))] ?? null;
    }
}
