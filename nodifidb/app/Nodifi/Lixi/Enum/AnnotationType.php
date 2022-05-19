<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self code()
 * @method static self endUserMessage()
 * @method static self message()
 * @method static self technical()
 *
 * @method static bool isCode(int|string $value = null)
 * @method static bool isEndUserMessage(int|string $value = null)
 * @method static bool isMessage(int|string $value = null)
 * @method static bool isTechnical(int|string $value = null)
 */
class AnnotationType extends Enum
{
    protected static function values(): array
    {
        return [
            'code' => 'Code',
            'endUserMessage' => 'End User Message',
            'message' => 'Message',
            'technical' => 'Technical',
        ];
    }
}
