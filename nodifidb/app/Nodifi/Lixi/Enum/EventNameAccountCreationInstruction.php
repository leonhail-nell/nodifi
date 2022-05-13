<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self cancelled()
 * @method static self discharged()
 * @method static self settled()
 * @method static self withdrawn()
 *
 * @method static self isCancelled(int|string $value = null)
 * @method static self isDischarged(int|string $value = null)
 * @method static self isSettled(int|string $value = null)
 * @method static self isWithdrawn(int|string $value = null)
 */
class EventNameAccountCreationInstruction extends Enum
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
