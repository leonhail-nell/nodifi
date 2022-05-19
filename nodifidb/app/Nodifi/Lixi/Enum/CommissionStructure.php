<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self other()
 * @method static self trailOnly()
 * @method static self upFrontOnly()
 * @method static self upFrontPlusTrail()
 *
 * @method static bool isOther(int|string $value = null)
 * @method static bool isTrailOnly(int|string $value = null)
 * @method static bool isUpFrontOnly(int|string $value = null)
 * @method static bool isUpFrontPlusTrail(int|string $value = null)
 */
class CommissionStructure extends Enum
{
    protected static function values(): array
    {
        return [
            'other' => 'Other',
            'trailOnly' => 'Trail Only',
            'upFrontOnly' => 'Up Front Only',
            'upFrontPlusTrail' => 'Up Front Plus Trail',
        ];
    }
}
