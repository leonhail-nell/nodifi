<?php

declare(strict_types=1);

namespace App\Leads\Enum\Embr;

enum CreditRating: string
{
    case Excellent = 'Excellent';

    case Good = 'Good';

    case Average = 'Average';

    case BelowAverage = 'Below Average';

    case Poor = 'Poor';

    case Unknown = "Don't Know";
}
