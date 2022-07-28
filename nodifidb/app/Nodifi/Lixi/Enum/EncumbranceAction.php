<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self continue()
 * @method static self discharge()
 * @method static self register()
 *
 * @method static self isContinue(int|string $value = null)
 * @method static self isDischarge(int|string $value = null)
 * @method static self isRegister(int|string $value = null)
 */
class EncumbranceAction extends Enum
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
