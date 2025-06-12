<?php

declare(strict_types=1);

namespace App\Quotes\Enums;

enum CreditHistory: string
{
    case NoInfringements = 'No Infringements';

    case PaidInfringements = 'Paid Infringements';

    case UnpaidInfringements = 'Unpaid Infringements';
}
