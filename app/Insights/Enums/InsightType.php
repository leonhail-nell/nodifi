<?php

declare(strict_types=1);

namespace App\Insights\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Illuminate\Support\Str;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum InsightType: string
{
    case Account = 'Account';

    case Address = 'Address';

    case CreditInformation = 'CreditInformation';

    case DriversLicense = 'DriversLicense';

    case Employment = 'Employment';

    public function morphMapKey(): string
    {
        return Str::of('insight_type_')
            ->append(Str::snake($this->value))
            ->toString();
    }
}
