<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self email()
 * @method static self officeMobile()
 * @method static self officePhone()
 *
 * @method static bool isEmail(int|string $value = null)
 * @method static bool isOfficeMobile(int|string $value = null)
 * @method static bool isOfficePhone(int|string $value = null)
 */
class PreferredContactCompany extends Enum
{
    protected static function values(): array
    {
        return [
            'email' => 'Email',
            'officeMobile' => 'Office Mobile',
            'officePhone' => 'Office Phone',
        ];
    }
}
