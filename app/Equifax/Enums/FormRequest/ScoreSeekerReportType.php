<?php

declare(strict_types=1);

namespace App\Equifax\Enums\FormRequest;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ScoreSeekerReportType: string
{
    case WhatIf = 'What If';

    case Behavioural = 'Behavioural';

    public function toEquifax(): string
    {
        return match ($this) {
            self::WhatIf => 'whatIf',
            self::Behavioural => 'behavioural',
        };
    }
}
