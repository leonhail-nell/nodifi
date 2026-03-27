<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum IntroducerType: string
{
    case Afx = 'AFX';

    case PrivateIntroducer = 'Private Introducer';
}
