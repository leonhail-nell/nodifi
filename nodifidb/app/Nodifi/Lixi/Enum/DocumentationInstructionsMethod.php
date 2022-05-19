<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self email()
 * @method static self post()
 * @method static self eSign()
 *
 * @method static bool isEmail(int|string $value = null)
 * @method static bool isPost(int|string $value = null)
 * @method static bool isESign(int|string $value = null)
 */
class DocumentationInstructionsMethod extends Enum
{
    protected static function values(): array
    {
        return [
            'email' => 'Email',
            'post' => 'Post',
            'eSign' => 'eSign',
        ];
    }
}
