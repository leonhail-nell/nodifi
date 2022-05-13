<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self nonResident()
 * @method static self permanentlyinAustralia()
 * @method static self temporarilyinAustralia()
 *
 * @method static self isNonResident(int|string $value = null)
 * @method static self isPermanentlyinAustralia(int|string $value = null)
 * @method static self isTemporarilyinAustralia(int|string $value = null)
 */
class ResidencyStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'nonResident' => 'Non Resident',
            'permanentlyinAustralia' => 'Permanently in Australia',
            'temporarilyinAustralia' => 'Temporarily in Australia',
        ];
    }
}
