<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Commercial;

use Spatie\Enum\Enum;

/**
 * @method static self none()
 * @method static self trailer()
 * @method static bool isNone(int|string $value = null)
 * @method static bool isTrailer(int|string $value = null)
 */
class AdditionalAsset extends Enum
{
    protected static function values(): array
    {
        return [
            'none' => 'None',
            'trailer' => 'Trailer',
        ];
    }
}
