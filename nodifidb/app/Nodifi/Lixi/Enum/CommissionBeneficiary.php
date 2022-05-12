<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self aggregator()
 * @method static self originator()
 * @method static self other()
 *
 * @method static self isAggregator(int|string $value = null)
 * @method static self isOriginator(int|string $value = null)
 * @method static self isOther(int|string $value = null)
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
