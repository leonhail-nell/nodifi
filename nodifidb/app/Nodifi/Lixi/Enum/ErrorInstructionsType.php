<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self dataError()
 * @method static self information()
 * @method static self systemError()
 *
 * @method static self isDataError(int|string $value = null)
 * @method static self isInformation(int|string $value = null)
 * @method static self isSystemError(int|string $value = null)
 */
class ErrorInstructionsType extends Enum
{
    protected static function values(): array
    {
        return [
            'dataError' => 'Data Error',
            'information' => 'Information',
            'systemError' => 'System Error',
        ];
    }
}
