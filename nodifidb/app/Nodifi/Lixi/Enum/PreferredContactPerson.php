<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self email()
 * @method static self homePhone()
 * @method static self mobile()
 * @method static self workPhone()
 *
 * @method static bool isEmail(int|string $value = null)
 * @method static bool isHomePhone(int|string $value = null)
 * @method static bool isMobile(int|string $value = null)
 * @method static bool isWorkPhone(int|string $value = null)
 */
class PreferredContactPerson extends Enum
{
    protected static function values(): array
    {
        return [
            'email' => 'Email',
            'homePhone' => 'Home Phone',
            'mobile' => 'Mobile',
            'workPhone' => 'Work Phone',
        ];
    }
}
