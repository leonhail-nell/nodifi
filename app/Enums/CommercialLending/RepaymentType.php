<?php

declare(strict_types=1);

namespace App\Enums\CommercialLending;

enum RepaymentType: string
{
    case InterestOnly = 'Interest Only';

    case PrincipalAndInterest = 'Principal And Interest';
}
