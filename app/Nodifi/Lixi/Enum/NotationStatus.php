<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self active()
 * @method static self activeDealingsLodged()
 * @method static self cancelled()
 * @method static self completed()
 * @method static self expired()
 * @method static self filed()
 * @method static self lodged()
 * @method static self registered()
 * @method static self terminated()
 * @method static self unregistered()
 * @method static self unregisteredDataEntryIncomplete()
 * @method static bool isActive(int|string $value = null)
 * @method static bool isActiveDealingsLodged(int|string $value = null)
 * @method static bool isCancelled(int|string $value = null)
 * @method static bool isCompleted(int|string $value = null)
 * @method static bool isExpired(int|string $value = null)
 * @method static bool isFiled(int|string $value = null)
 * @method static bool isLodged(int|string $value = null)
 * @method static bool isRegistered(int|string $value = null)
 * @method static bool isTerminated(int|string $value = null)
 * @method static bool isUnregistered(int|string $value = null)
 * @method static bool isUnregisteredDataEntryIncomplete(int|string $value = null)
 */
class NotationStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'active' => 'Active',
            'activeDealingsLodged' => 'Active Dealings Lodged',
            'cancelled' => 'Cancelled',
            'completed' => 'Completed',
            'expired' => 'Expired',
            'filed' => 'Filed',
            'lodged' => 'Lodged',
            'registered' => 'Registered',
            'terminated' => 'Terminated',
            'unregistered' => 'Unregistered',
            'unregisteredDataEntryIncomplete' => 'Unregistered - Data Entry Incomplete',
        ];
    }
}
