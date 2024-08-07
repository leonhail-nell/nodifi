<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self automaticRollover()
 * @method static self hold()
 * @method static self partialRollover()
 * @method static self payOut()
 * @method static bool isAutomaticRollover(int|string $value = null)
 * @method static bool isHold(int|string $value = null)
 * @method static bool isPartialRollover(int|string $value = null)
 * @method static bool isPayOut(int|string $value = null)
 */
class DepositMaturityInstructionType extends Enum
{
    protected static function values(): array
    {
        return [
            'automaticRollover' => 'Automatic Rollover',
            'hold' => 'Hold',
            'partialRollover' => 'Partial Rollover',
            'payOut' => 'Pay Out',
        ];
    }
}
