<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self active()
 * @method static self cancelled()
 *
 * @method static bool isActive(int|string $value = null)
 * @method static bool isCancelled(int|string $value = null)
 */
class AbnStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'active' => 'Active',
            'cancelled' => 'Cancelled',
        ];
    }
}
