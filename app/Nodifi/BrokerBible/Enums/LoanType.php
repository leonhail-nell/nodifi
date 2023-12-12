<?php

declare(strict_types=1);

namespace App\Nodifi\BrokerBible\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Values;
use Illuminate\Support\Str;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum LoanType: string
{
    use Values;

    case Facility = 'Facility';

    case NoDoc = 'No Doc';

    case Unsecured = 'Unsecured';

    case Secured = 'Secured';

    case OtherIncome = 'Other Income';

    public function slug(): string
    {
        return Str::slug($this->value);
    }
}
