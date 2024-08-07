<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self inPerson()
 * @method static self viaVideoConference()
 * @method static bool isInPerson(int|string $value = null)
 * @method static bool isViaVideoConference(int|string $value = null)
 */
class InterviewMethod extends Enum
{
    protected static function values(): array
    {
        return [
            'inPerson' => 'In Person',
            'viaVideoConference' => 'Via Video Conference',
        ];
    }
}
