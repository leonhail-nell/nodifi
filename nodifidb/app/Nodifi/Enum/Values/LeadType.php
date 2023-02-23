<?php

namespace App\Nodifi\Enum\Values;

use Spatie\Enum\Enum;

/**
 * @method static self badCredit()
 * @method static self qualified()
 * @method static bool isBadCredit(int|string $value = null)
 * @method static bool isQualified(int|string $value = null)
 */
class LeadType extends Enum
{
    protected static function values(): array
    {
        return [
            'badCredit' => 'Bad Credit',
            'qualified' => 'Qualified',
        ];
    }
}
