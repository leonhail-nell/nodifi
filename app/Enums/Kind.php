<?php

declare(strict_types=1);

namespace App\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Kind: string
{
    case Loan = '2-1';

    case Part = '3-1';

    case Person = '4-1';

    case Business = '5-1';

    case Reference = '6-1';

    case Purchase = '9-1';

    case Asset = '10-1';

    case Expense = '11-1';

    case Income = '12-1';

    case Liability = '13-1';

    case FinancialLog = '61-1';
}
