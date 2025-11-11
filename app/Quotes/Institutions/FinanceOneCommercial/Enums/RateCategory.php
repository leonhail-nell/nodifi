<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\FinanceOneCommercial\Enums;

enum RateCategory: string
{
    case Silver = 'Silver';

    case Gold = 'Gold';

    case Platinum = 'Platinum';

    case Plus = 'Plus';
}
