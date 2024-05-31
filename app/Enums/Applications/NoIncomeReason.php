<?php

declare(strict_types=1);

namespace App\Enums\Applications;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum NoIncomeReason: string
{
    use TriesFromNull;

    case Student = 'Student';

    case Travel = 'Travel';

    case Illness = 'Illness';

    case Prison = 'Prison';

    case OtherReason = 'Other Reason';

    case UnpaidMaternityLeave = 'Unpaid Maternity Leave';
}
