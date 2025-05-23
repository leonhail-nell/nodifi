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

    public static function fromConsentAndPermissionType(ConsentAndReport $consent, PermissionType $permissionType): self
    {
        return match (true) {
            $permissionType === PermissionType::Commercial => self::CommercialConsumer,
            $consent === ConsentAndReport::ConsumerCommercial => self::ConsumerCommercial,
            default => self::Consumer,
        };
    }
}
