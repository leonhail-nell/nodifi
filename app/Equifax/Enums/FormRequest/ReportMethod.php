<?php

declare(strict_types=1);

namespace App\Equifax\Enums\FormRequest;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ReportMethod: string
{
    case PersonalDetails = 'Personal Details';

    case FileNumber = 'File Number';
}
