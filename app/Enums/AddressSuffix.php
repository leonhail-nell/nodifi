<?php

declare(strict_types=1);

namespace App\Enums;

enum AddressSuffix: string
{
    case CN = 'Central';

    case E = 'East';

    case EX = 'Extension';

    case LR = 'Lower';

    case N = 'North';

    case NE = 'North East';

    case NW = 'North West';

    case S = 'South';

    case SE = 'South East';

    case SW = 'South West';

    case UP = 'Upper';

    case W = 'West';
}
