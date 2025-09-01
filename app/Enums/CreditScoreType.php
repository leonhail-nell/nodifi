<?php

declare(strict_types=1);

namespace App\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum CreditScoreType: string
{
    case Comprehensive = 'Comprehensive';

    case NegativeData = 'NegativeData';

    case One = 'One';

    case OnePointOne = '1.1';
}
