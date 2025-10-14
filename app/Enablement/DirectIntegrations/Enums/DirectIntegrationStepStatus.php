<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum DirectIntegrationStepStatus: string
{
    case Valid = 'Valid';

    case Invalid = 'Invalid';

    public static function fromBoolean(bool $value): self
    {
        return $value ? self::Valid : self::Invalid;
    }
}
