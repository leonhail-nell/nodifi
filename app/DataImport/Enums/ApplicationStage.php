<?php

declare(strict_types=1);

namespace App\DataImport\Enums;

use App\Nodifi\Enum\Values\ApplicationStage as NodifiApplicationStage;

final class ApplicationStage
{
    private const array MAP = [
        'new' => 'new',
        'active' => 'active',
        'submitted to lender' => 'submittedToLender',
        'approved with conditions' => 'approvedWithConditions',
        'sent for settlement' => 'sentForSettlement',
        'closed won' => 'closedWon',
        'closed lost' => 'closedLost',
        'referred out' => 'referredOut',
        'owner assigned' => 'ownerAssigned',
        'attempted contact' => 'attemptedContact',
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

        return (string) NodifiApplicationStage::$key()->value;
    }
}
