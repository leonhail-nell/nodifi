<?php

declare(strict_types=1);

namespace App\Enablement\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum SubmitViaApiStatus: string
{
    case Success = 'Success';

    case Failed = 'Failed';

    case Processing = 'Processing';
}
