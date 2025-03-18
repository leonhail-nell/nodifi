<?php

declare(strict_types=1);

namespace App\MyCRM\Enums;

enum DealStatus: string
{
    case New = 'New';

    case Review = 'Review';

    case Submitted = 'Submitted';

    case Approved = 'Approved';

    case Deferred = 'Deferred';

    case Settled = 'Settled';

    case ClosedLost = 'ClosedLost';
}
