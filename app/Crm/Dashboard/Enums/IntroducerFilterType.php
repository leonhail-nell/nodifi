<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum IntroducerFilterType: string
{
    use TriesFromNull;

    case Both = 'Both';

    case Afx = 'AFX';

    case PrivateIntroducer = 'Private Introducer';
}
