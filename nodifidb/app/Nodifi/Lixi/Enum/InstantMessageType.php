<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self weChat()
 *
 * @method static bool isWeChat(int|string $value = null)
 */
class InstantMessageType extends Enum
{
    protected static function values(): array
    {
        return [
            'weChat' => 'WeChat',
        ];
    }
}
