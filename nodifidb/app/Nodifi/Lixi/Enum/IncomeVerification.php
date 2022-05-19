<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self fullyVerified()
 * @method static self selfCertified()
 *
 * @method static bool isFullyVerified(int|string $value = null)
 * @method static bool isSelfCertified(int|string $value = null)
 */
class IncomeVerification extends Enum
{
    protected static function values(): array
    {
        return [
            'fullyVerified' => 'Fully Verified',
            'selfCertified' => 'Self Certified',
        ];
    }
}
