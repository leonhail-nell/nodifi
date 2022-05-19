<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self nonResident()
 * @method static self permanentlyInAustralia()
 * @method static self temporarilyInAustralia()
 *
 * @method static bool isNonResident(int|string $value = null)
 * @method static bool isPermanentlyInAustralia(int|string $value = null)
 * @method static bool isTemporarilyInAustralia(int|string $value = null)
 */
class ResidencyStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'nonResident' => 'Non Resident',
            'permanentlyInAustralia' => 'Permanently in Australia',
            'temporarilyInAustralia' => 'Temporarily in Australia',
        ];
    }
}
