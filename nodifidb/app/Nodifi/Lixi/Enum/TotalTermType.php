<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self amortisationTerm()
 * @method static self totalTerm()
 *
 * @method static bool isAmortisationTerm(int|string $value = null)
 * @method static bool isTotalTerm(int|string $value = null)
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
