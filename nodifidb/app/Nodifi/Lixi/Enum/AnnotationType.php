<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self code()
 * @method static self endUserMessage()
 * @method static self message()
 * @method static self technical()
 *
 * @method static self isCode(int|string $value = null)
 * @method static self isEndUserMessage(int|string $value = null)
 * @method static self isMessage(int|string $value = null)
 * @method static self isTechnical(int|string $value = null)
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
