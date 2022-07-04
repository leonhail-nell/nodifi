<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self cancelled()
 * @method static self discharged()
 * @method static self settled()
 * @method static self withdrawn()
 *
 * @method static bool isCancelled(int|string $value = null)
 * @method static bool isDischarged(int|string $value = null)
 * @method static bool isSettled(int|string $value = null)
 * @method static bool isWithdrawn(int|string $value = null)
 */
class EventNameAccountCreationInstructions extends Enum
{
    protected static function values(): array
    {
        return [
            'cancelled' => 'Cancelled',
            'discharged' => 'Discharged',
            'settled' => 'Settled',
            'withdrawn' => 'Withdrawn',
        ];
    }
}
