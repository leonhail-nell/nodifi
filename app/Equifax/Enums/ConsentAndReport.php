<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ConsentAndReport: string
{
    case Consumer = 'I have obtained written consent to access this individuals credit file on their behalf';

    case ConsumerCommercial = 'Consent obtained to include consumer and commercial data';

    public function toCode(): PermissionTypeCode
    {
        return match ($this) {
            self::Consumer => PermissionTypeCode::Consumer,
            self::ConsumerCommercial => PermissionTypeCode::ConsumerCommercial,
        };
    }
}
