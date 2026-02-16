<?php

declare(strict_types=1);

namespace App\Quotes\Enums;

enum PaymentRateType: string
{
    case Actual = 'actual';

    case Base = 'base';

    case Max = 'max';
}
