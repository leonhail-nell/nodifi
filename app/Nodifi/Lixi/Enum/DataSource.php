<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self GNAF()
 * @method static self RPData()
 * @method static bool isGNAF(int|string $value = null)
 * @method static bool isRPData(int|string $value = null)
 */
class DataSource extends Enum
{
    protected static function values(): array
    {
        return [
            'RPData' => 'RP Data',
        ];
    }
}
