<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self joint()
 * @method static self sole()
 * @method static bool isJoint(int|string $value = null)
 * @method static bool isSole(int|string $value = null)
 */
class AccountHolding extends Enum
{
    protected static function values(): array
    {
        return [
            'joint' => 'Joint',
            'sole' => 'Sole',
        ];
    }
}
