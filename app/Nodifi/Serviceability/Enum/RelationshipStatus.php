<?php

namespace App\Nodifi\Serviceability\Enum;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\Enum\Enum;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self partnered()
 * @method static self single()
 * @method static bool isPartnered(int|string $value = null)
 * @method static bool isSingle(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class RelationshipStatus extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return array_map('strval', static::values());
    }

    protected static function values(): array
    {
        return [
            'partnered' => 'Partnered',
            'single' => 'Single',
        ];
    }
}
