<?php

declare(strict_types=1);

namespace App\Enablement\ApplicationValidation\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Location: string
{
    case Purchases = 'Purchases';

    case LoanDetails = 'Loan Details';

    case PreferencesAndPriorities = 'Preferences & Priorities';

    case People = 'People';

    case Income = 'Income';

    case AssetsAndLiabilities = 'Assets & Liabilities';

    case Expenses = 'Expenses';

    case References = 'References';

    case Other = 'Other';
}
