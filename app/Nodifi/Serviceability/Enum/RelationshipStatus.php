<?php

namespace App\Nodifi\Serviceability\Enum;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\Enum\Enum;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self partnered()
 * @method static self single()
 * @method static bool isPartnered(int_string $value = null)
 * @method static bool isSingle(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class RelationshipStatus extends Enum
{
    protected static function labels(): array
    {
        return static::values();
    }

    protected static function values(): array
    {
        return [
            'partnered' => 'Partnered',
            'single' => 'Single',
        ];
    }
}
