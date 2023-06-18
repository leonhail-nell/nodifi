<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self homePhone()
 * @method static self mobilePhone()
 * @method static self workPhone()
 * @method static self emailAddress()
 * @method static bool isHomephone(int|string $value = null)
 * @method static bool isMobilephone(int|string $value = null)
 * @method static bool isWorkphone(int|string $value = null)
 * @method static bool isEmailaddress(int|string $value = null)
 */
class ContactMethods extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'homePhone' => 'home_phone',
            'mobilePhone' => 'mobile_phone',
            'workPhone' => 'work_phone',
            'emailAddress' => 'email_address',
        ];
    }
}
