<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Enums;

enum State: string
{
    case ACT = 'ACT';

    case NSW = 'NSW';

    case NT = 'NT';

    case QLD = 'QLD';

    case SA = 'SA';

    case TAS = 'TAS';

    case VIC = 'VIC';

    case WA = 'WA';
}
