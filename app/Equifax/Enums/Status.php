<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

enum Status: string
{
    case Pending = 'Pending';

    case Running = 'Running';

    case Complete = 'Complete';

    case Failed = 'Failed';
}
