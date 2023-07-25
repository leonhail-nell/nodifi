<?php

declare(strict_types=1);

namespace App\Nodifi\Enum;

use ArchTech\Enums\Values;

enum BodyType: string
{
    use Values;

    case Coupe = 'Coupe';

    case FourWD = '4WD';

    case Hatch = 'Hatch';

    case Sedan = 'Sedan';

    case StationWagon = 'Station Wagon';

    case Utility = 'Utility';
}
