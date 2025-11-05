<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Consumer;

use App\Nodifi\Enum\Values\Gender;
use App\Nodifi\Enum\Values\MaritalStatus;

enum Title: string
{
    case Mr = 'Mr';

    case Miss = 'Miss';

    case Mrs = 'Mrs';

    case Dr = 'Dr';

    case Sir = 'Sir';

    case Ms = 'Ms';

    case Prof = 'Prof';

    public static function fromNodifi(?Gender $gender, ?MaritalStatus $maritalStatus): ?self
    {
        return match (true) {
            $gender?->isMale() => self::Mr,
            $gender?->isFemale() && $maritalStatus?->isMarried() => self::Mrs,
            $gender?->isFemale() && ! $maritalStatus?->isMarried() => self::Ms,
            default => null,
        };
    }
}
