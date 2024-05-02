<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\Equifax\Enums\FormRequest\PermissionType;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum PermissionTypeCode: string
{
    case ConsumerCommercial = 'XY';

    case CommercialConsumer = 'YX';

    case Consumer = 'X';

    case Commercial = 'Y';

    public static function fromRequest(PermissionType $permissionType): self
    {
        return match ($permissionType) {
            PermissionType::ConsumerCommercial => self::ConsumerCommercial,
            PermissionType::CommercialConsumer => self::CommercialConsumer,
            PermissionType::Commercial => self::Commercial,
            default => self::Consumer,
        };
    }
}
