<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self amount()
 * @method static self percent()
 * @method static bool isAmount(int|string $value = null)
 * @method static bool isPercent(int|string $value = null)
 */
class BalloonRVInputPattern extends Enum
{
    protected static function values(): array
    {
        return [
            'amount' => 'Amount',
            'percent' => 'Percent',
        ];
    }
}
