<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self inPerson()
 * @method static self videoConference()
 *
 * @method static bool isInPerson(int|string $value = null)
 * @method static bool isVideoConference(int|string $value = null)
 */
class IdentityCheckMethod extends Enum
{
    protected static function values(): array
    {
        return [
            'inPerson' => 'In Person',
            'videoConference' => 'Video Conference',
        ];
    }
}
