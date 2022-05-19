<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self active()
 * @method static self passive()
 *
 * @method static bool isActive(int|string $value = null)
 * @method static bool isPassive(int|string $value = null)
 */
class OecdCRSStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'active' => 'Active',
            'passive' => 'Passive',
        ];
    }
}
