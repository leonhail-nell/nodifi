<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ApplicationQuoteType: string
{
    case LenderComparison = 'Lender Comparison';

    case LoanCalculator = 'Loan Calculator';
}
