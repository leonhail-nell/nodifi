<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self gnaf()
 * @method static self rpData()
 *
 * @method static bool isGnaf(int|string $value = null)
 * @method static bool isRpData(int|string $value = null)
 */
class DataSource extends Enum
{
    protected static function values(): array
    {
        return [
            'gnaf' => 'GNAF',
            'rpData' => 'RP Data',
        ];
    }
}
