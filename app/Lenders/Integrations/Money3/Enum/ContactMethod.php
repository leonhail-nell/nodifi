<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self homePhone()
 * @method static self workPhone()
 * @method static self email()
 * @method static self mobile()
 * @method static self fax()
 * @method static bool isHomePhone(int|string $value = null)
 * @method static bool isWorkPhone(int|string $value = null)
 * @method static bool isEmail(int|string $value = null)
 * @method static bool isMobile(int|string $value = null)
 * @method static bool isFax(int|string $value = null)
 */
class ContactMethod extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return static::values();
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'homePhone' => 'Home Phone',
            'workPhone' => 'Work Phone',
            'email' => 'Email',
            'mobile' => 'Mobile',
            'fax' => 'Fax',
        ];
    }
}
