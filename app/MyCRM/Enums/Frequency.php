<?php

declare(strict_types=1);

namespace App\MyCRM\Enums;

enum Frequency: string
{
    case Yearly = 'Yearly';

    case HalfYearly = 'HalfYearly';

    case Quarterly = 'Quarterly';

    case Monthly = 'Monthly';

    case Forthnightly = 'Forthnightly';

    case Weekly = 'Weekly';
}
