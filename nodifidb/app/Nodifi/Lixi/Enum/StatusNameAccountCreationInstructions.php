<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self current()
 * @method static self discharged()
 * @method static self pendingSettlement()
 *
 * @method static bool isCurrent(int|string $value = null)
 * @method static bool isDischarged(int|string $value = null)
 * @method static bool isPendingSettlement(int|string $value = null)
 */
class StatusNameAccountCreationInstructions extends Enum
{
    protected static function values(): array
    {
        return [
            'current' => 'Current',
            'discharged' => 'Discharged',
            'pendingSettlement' => 'Pending Settlement',
        ];
    }
}
