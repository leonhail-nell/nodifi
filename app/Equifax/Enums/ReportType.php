<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ReportType: string
{
    case ScoreSeeker = 'Score Seeker';

    case CommercialApply = 'Commercial Apply';

    case Apply = 'Apply';

    case PpsrSearch = 'PPSR Search';

    case CompanyExtract = 'Company Extract';
}
