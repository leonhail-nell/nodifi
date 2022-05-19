<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self collectFromNearestBranch()
 * @method static self email()
 * @method static self post()
 *
 * @method static bool isCollectFromNearestBranch(int|string $value = null)
 * @method static bool isEmail(int|string $value = null)
 * @method static bool isPost(int|string $value = null)
 */
class DocumentationDeliveryMethod extends Enum
{
    protected static function values(): array
    {
        return [
            'collectFromNearestBranch' => 'Collect From Nearest Branch',
            'email' => 'Email',
            'post' => 'Post',
        ];
    }
}
