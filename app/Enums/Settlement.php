<?php

declare(strict_types=1);

namespace App\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Settlement: string
{
    case asap = 'ASAP';

    case days7 = '7 Days';

    case days14 = '14 Days';

    case days30 = '30 Days';

    case days30Plus = '30 Days Plus';
}
