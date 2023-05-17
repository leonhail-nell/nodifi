<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\PaymentPeriod;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum RepaymentIn: string implements HasLabel
{
    use Labellable;

    case Advance = 'Advance';

    case Arrears = 'Arrears';

    case TwoMonthsInArrears = '2 months in Arrears';
}
