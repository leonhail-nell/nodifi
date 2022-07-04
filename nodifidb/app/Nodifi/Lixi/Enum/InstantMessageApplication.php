<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self wechat()
 * @method static bool isWechat(int|string $value = null)
 */
class InstantMessageApplication extends Enum
{
    protected static function values(): array
    {
        return [
            'wechat' => 'WeChat',
        ];
    }
}
