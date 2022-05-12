<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self regulated()
 * @method static self unregulated()
 *
 * @method static self isRegulated(int|string $value = null)
 * @method static self isUnregulated(int|string $value = null)
 */
class NCCPStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'regulated' => 'Regulated',
            'unregulated' => 'Unregulated',
        ];
    }
}
