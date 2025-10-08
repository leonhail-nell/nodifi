<?php

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Enums\Concerns\TriesFromNull;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\Enum\Enum as BaseEnum;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self A()
 * @method static self B()
 * @method static self C()
 * @method static bool isA(int|string $value = null)
 * @method static bool isB(int|string $value = null)
 * @method static bool isC(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class RiskTier extends BaseEnum implements Nodifiable
{
    use MapsToLender;
    use TriesFromNull;

    public static function map(): array
    {
        return [
            //
        ];
    }

    public function nodifiEnum(): string
    {
        return '';
    }
}
