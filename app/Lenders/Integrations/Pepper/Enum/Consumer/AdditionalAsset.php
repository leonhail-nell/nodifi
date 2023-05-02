<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Consumer;

use Spatie\Enum\Enum;

/**
 * @method static self none()
 * @method static self outboardEngine()
 * @method static self trailer()
 * @method static self trailerAndOutboardEngine()
 * @method static bool isNone(int|string $value = null)
 * @method static bool isOutboardEngine(int|string $value = null)
 * @method static bool isTrailer(int|string $value = null)
 * @method static bool isTrailerAndOutboardEngine(int|string $value = null)
 */
class AdditionalAsset extends Enum
{
    protected static function values(): array
    {
        return [
            'none' => 'None',
            'outboardEngine' => 'Outboard Engine',
            'trailer' => 'Trailer',
            'trailerAndOutboardEngine' => 'Trailer and Outboard Engine',
        ];
    }
}
