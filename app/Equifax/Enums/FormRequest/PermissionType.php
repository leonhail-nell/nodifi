<?php

declare(strict_types=1);

namespace App\Equifax\Enums\FormRequest;

use App\Equifax\Enums\PermissionTypeCode;
use App\Equifax\Enums\ReportType;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum PermissionType: string
{
    case ConsumerCommercial = 'Consumer + Commercial';

    case CommercialConsumer = 'Commercial + Consumer';

    case Commercial = 'Commercial';

    case Consumer = 'Consumer';

    public function toCode(): PermissionTypeCode
    {
        return match ($this) {
            self::ConsumerCommercial => PermissionTypeCode::ConsumerCommercial,
            self::CommercialConsumer => PermissionTypeCode::CommercialConsumer,
            self::Commercial => PermissionTypeCode::Commercial,
            default => PermissionTypeCode::Consumer
        };
    }

    public function toReportType(): ReportType
    {
        return match ($this) {
            self::Commercial => ReportType::CommercialApply,
            self::CommercialConsumer => ReportType::ScoreSeeker,
            self::ConsumerCommercial => ReportType::ScoreSeeker,
            default => ReportType::Apply,
        };
    }
}
