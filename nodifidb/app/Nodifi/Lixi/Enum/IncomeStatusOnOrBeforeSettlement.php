<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self ends()
 * @method static self ongoing()
 * @method static self starts()
 *
 * @method static bool isEnds(int|string $value = null)
 * @method static bool isOngoing(int|string $value = null)
 * @method static bool isStarts(int|string $value = null)
 */
class IncomeStatusOnOrBeforeSettlement extends Enum
{
    protected static function values(): array
    {
        return [
            'ends' => 'Ends',
            'ongoing' => 'Ongoing',
            'starts' => 'Starts',
        ];
    }
}
