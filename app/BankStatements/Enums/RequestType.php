<?php

declare(strict_types=1);

namespace App\BankStatements\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum RequestType: string
{
    case Individual = 'Individual';

    case BusinessEntity = 'BusinessEntity';
}
