<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self company()
 * @method static self enduring()
 * @method static self general()
 * @method static self other()
 *
 * @method static bool isCompany(int|string $value = null)
 * @method static bool isEnduring(int|string $value = null)
 * @method static bool isGeneral(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class PowerOfAttorneyType extends Enum
{
    protected static function values(): array
    {
        return [
            'company' => 'Company',
            'enduring' => 'Enduring',
            'general' => 'General',
            'other' => 'Other',
        ];
    }
}
