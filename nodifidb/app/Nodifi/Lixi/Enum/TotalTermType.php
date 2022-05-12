<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self amortisationTerm()
 * @method static self totalTerm()
 *
 * @method static self isAmortisationTerm(int|string $value = null)
 * @method static self isTotalTerm(int|string $value = null)
 */
class TotalTermType extends Enum
{
    protected static function values(): array
    {
        return [
            'amortisationTerm' => 'Amortisation Term',
            'totalTerm' => 'Total Term',
        ];
    }
}
