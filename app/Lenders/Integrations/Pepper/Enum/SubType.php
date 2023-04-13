<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self outboardEngine()
 * @method static self trailer()
 * @method static self nil()
 * @method static bool isOutboardEngine(int|string $value = null)
 * @method static bool isTrailer(int|string $value = null)
 * @method static bool isNil(int|string $value = null)
 */
class SubType extends Enum
{
    protected static function values(): array
    {
        return [
            'outboardEngine' => 'Outboard Engine',
            'trailer' => 'Trailer',
        ];
    }
}
