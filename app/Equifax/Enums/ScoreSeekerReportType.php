<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\Equifax\Enums\FormRequest\ScoreSeekerReportType as RequestReportType;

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
