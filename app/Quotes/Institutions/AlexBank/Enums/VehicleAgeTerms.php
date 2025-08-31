<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AlexBank\Enums;

use App\Enums\LoanTerm;

enum VehicleAgeTerms: string
{
    case ZeroToFiveYears = '0-5 years term';

    case SixToSevenYears = '6-7 years term';

    public static function fromActualTerm(int $actualTerm): self
    {
        return $actualTerm <= LoanTerm::TERM_60_MONTHS->value
            ? self::ZeroToFiveYears
            : self::SixToSevenYears;
    }
}
