<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self nonPhotographic()
 * @method static self photographic()
 * @method static self secondary()
 * @method static bool isNonPhotographic(int|string $value = null)
 * @method static bool isPhotographic(int|string $value = null)
 * @method static bool isSecondary(int|string $value = null)
 */
class DocumentCategory extends Enum
{
    protected static function values(): array
    {
        return [
            'nonPhotographic' => 'Non Photographic',
            'photographic' => 'Photographic',
            'secondary' => 'Secondary',
        ];
    }
}
