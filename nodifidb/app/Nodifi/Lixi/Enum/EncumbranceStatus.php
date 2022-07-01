<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self continue()
 * @method static self discharge()
 * @method static self register()
 *
 * @method static bool isContinue(int|string $value = null)
 * @method static bool isDischarge(int|string $value = null)
 * @method static bool isRegister(int|string $value = null)
 */
class EncumbranceStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'continue' => 'Continue',
            'discharge' => 'Discharge',
            'register' => 'Register',
        ];
    }
}
