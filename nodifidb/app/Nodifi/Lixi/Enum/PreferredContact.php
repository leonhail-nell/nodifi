<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self email()
 * @method static self homePhone()
 * @method static self instantMessage()
 * @method static self mobile()
 * @method static self workPhone()
 *
 * @method static self isEmail(int|string $value = null)
 * @method static self isHomePhone(int|string $value = null)
 * @method static self isInstantMessage(int|string $value = null)
 * @method static self isMobile(int|string $value = null)
 * @method static self isWorkPhone(int|string $value = null)
 */
class PreferredContact extends Enum
{
    protected static function values(): array
    {
        return [
            'email' => 'Email',
            'homePhone' => 'Home Phone',
            'instantMessage' => 'Instant Message',
            'mobile' => 'Mobile',
            'workPhone' => 'Work Phone',
        ];
    }
}
