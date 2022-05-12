<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self email()
 * @method static self none()
 * @method static self post()
 *
 * @method static self isEmail(int|string $value = null)
 * @method static self isNone(int|string $value = null)
 * @method static self isPost(int|string $value = null)
 */
class PreferredCorrespondence extends Enum
{
    protected static function values(): array
    {
        return [
            'email' => 'Email',
            'none' => 'None',
            'post' => 'Post',
        ];
    }
}
