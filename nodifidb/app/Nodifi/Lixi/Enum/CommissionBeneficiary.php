<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self aggregator()
 * @method static self originator()
 * @method static self other()
 *
 * @method static bool isAggregator(int|string $value = null)
 * @method static bool isOriginator(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class CommissionBeneficiary extends Enum
{
    protected static function values(): array
    {
        return [
            'aggregator' => 'Aggregator',
            'originator' => 'Originator',
            'other' => 'Other',
        ];
    }
}
