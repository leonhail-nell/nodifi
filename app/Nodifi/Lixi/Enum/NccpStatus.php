<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self regulated()
 * @method static self unregulated()
 * @method static bool isRegulated(int|string $value = null)
 * @method static bool isUnregulated(int|string $value = null)
 */
class NccpStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'regulated' => 'Regulated',
            'unregulated' => 'Unregulated',
        ];
    }
}
