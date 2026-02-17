<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum OrganisationType: string
{
    case Organisation = 'organisation';

    case Business = 'business';
}
