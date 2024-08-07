<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self exempt()
 * @method static self nonExempt()
 * @method static bool isExempt(int|string $value = null)
 * @method static bool isNonExempt(int|string $value = null)
 */
class ExemptStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'exempt' => 'Exempt',
            'nonExempt' => 'Non Exempt',
        ];
    }
}
