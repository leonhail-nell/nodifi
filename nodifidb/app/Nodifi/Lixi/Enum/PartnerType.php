<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self generalPartner()
 * @method static self limitedPartner()
 *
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
