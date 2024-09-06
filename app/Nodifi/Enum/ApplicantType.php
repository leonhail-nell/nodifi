<?php

namespace App\Nodifi\Enum;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\Enum\Enum;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self business()
 * @method static self person()
 * @method static bool isBusiness(int|string $value = null)
 * @method static bool isPerson(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class ApplicantType extends Enum
{
    use TriesFromNull;

    protected static function values(): array
    {
        return [
            'business' => 'businesses',
            'person' => 'people',
        ];
    }
}
