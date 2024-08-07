<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self generalPartner()
 * @method static self limitedPartner()
 * @method static bool isGeneralPartner(int|string $value = null)
 * @method static bool isLimitedPartner(int|string $value = null)
 */
class PartnerType extends Enum
{
    protected static function values(): array
    {
        return [
            'generalPartner' => 'General Partner',
            'limitedPartner' => 'Limited Partner',
        ];
    }
}
