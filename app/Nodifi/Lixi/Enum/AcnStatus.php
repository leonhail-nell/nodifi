<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self active()
 * @method static self cancelled()
 * @method static bool isActive(int|string $value = null)
 * @method static bool isCancelled(int|string $value = null)
 */
class AcnStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'active' => 'Active',
            'cancelled' => 'Cancelled',
        ];
    }
}
