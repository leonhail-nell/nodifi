<?php

declare(strict_types=1);

namespace App\DataImport\Enums;

use App\Enums\Applications\ApplicationFormType;

final class ApplicationType
{
    private const array MAP = [
        'individual' => ApplicationFormType::Individual,
        'business' => ApplicationFormType::Business,
        'commercial' => ApplicationFormType::Commercial,
    ];

    public static function fromLabel(?string $value): ?ApplicationFormType
    {
        if (blank($value)) {
            return null;
        }

        return self::MAP[strtolower(trim($value))] ?? null;
    }
}
