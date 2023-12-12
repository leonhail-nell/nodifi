<?php

declare(strict_types=1);

namespace App\Nodifi\BrokerBible\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Values;
use Illuminate\Support\Str;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ApplicantType: string
{
    use Values;

    case Consumer = 'Consumer';

    case Commercial = 'Commercial';

    public function slug(): string
    {
        return Str::slug($this->value);
    }
}
