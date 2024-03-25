<?php

declare(strict_types=1);

namespace App\Equifax\Enums\FormRequest;

use App\Equifax\Enums\CountryCode;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum CountryCodeType: string
{
    case Australia = 'AU';

    case NewZealand = 'NZ';

    public function toCode(): CountryCode
    {
        return match ($this) {
            self::Australia => CountryCode::Australia,
            self::NewZealand => CountryCode::NewZealand,
        };
    }
}
