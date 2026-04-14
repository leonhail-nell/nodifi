<?php

declare(strict_types=1);

namespace App\DataImport\Enums;

use App\Nodifi\Enum\Values\ApplicationStatus as NodifiApplicationStatus;

final class ApplicationStatus
{
    private const array MAP = [
        'new' => 'new',
        'draft' => 'draft',
        'review' => 'review',
        'submitted' => 'submitted',
        'approved' => 'approved',
        'committed' => 'committed',
        'closed won' => 'closedWon',
        'closed - won' => 'closedWon',
        'closed lost' => 'closedLost',
        'closed - lost' => 'closedLost',
    ];

    public static function toNodifiValue(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $normalised = strtolower(trim($value));

        $key = self::MAP[$normalised] ?? null;

        if (is_null($key)) {
            return null;
        }

        return (string) NodifiApplicationStatus::$key()->value;
    }
}
