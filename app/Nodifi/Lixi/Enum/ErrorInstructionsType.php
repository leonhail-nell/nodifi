<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self dataError()
 * @method static self information()
 * @method static self systemError()
 * @method static bool isDataError(int|string $value = null)
 * @method static bool isInformation(int|string $value = null)
 * @method static bool isSystemError(int|string $value = null)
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
