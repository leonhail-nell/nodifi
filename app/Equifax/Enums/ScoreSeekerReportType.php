<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\Equifax\Enums\FormRequest\ScoreSeekerReportType as RequestReportType;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ScoreSeekerReportType: string
{
    case WhatIf = 'what-if';

    case Behavioural = 'behavioural';

    public static function fromRequest(RequestReportType $reportType): self
    {
        return match ($reportType) {
            RequestReportType::WhatIf => self::WhatIf,
            default => self::Behavioural,
        };
    }
}
