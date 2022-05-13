<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self casual()
 * @method static self contract()
 * @method static self fullTime()
 * @method static self partTime()
 * @method static self temporary()
 *
 * @method static self isCasual(int|string $value = null)
 * @method static self isContract(int|string $value = null)
 * @method static self isFullTime(int|string $value = null)
 * @method static self isPartTime(int|string $value = null)
 * @method static self isTemporary(int|string $value = null)
 */
class SelfEmployedBasis extends Enum
{
    protected static function values(): array
    {
        return [
            'casual' => 'Casual',
            'contract' => 'Contract',
            'fullTime' => 'Full Time',
            'partTime' => 'Part Time',
            'temporary' => 'Temporary',
        ];
    }
}
