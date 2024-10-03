<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Enums;

enum ApplicationQuoteType: string
{
    case LenderComparison = 'Lender Comparison';

    case LoanCalculator = 'Loan Calculator';
}
