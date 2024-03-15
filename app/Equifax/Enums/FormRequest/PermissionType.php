<?php

declare(strict_types=1);

namespace App\Equifax\Enums\FormRequest;

use App\Equifax\Enums\PermissionTypeCode;

enum PermissionType: string
{
    case ConsumerCommercial = 'Consumer + Commercial';

    case CommercialConsumer = 'Commercial + Consumer';

    public function toCode(): PermissionTypeCode
    {
        return match ($this) {
            self::ConsumerCommercial => PermissionTypeCode::ConsumerCommercial,
            self::CommercialConsumer => PermissionTypeCode::CommercialConsumer,
        };
    }
}
