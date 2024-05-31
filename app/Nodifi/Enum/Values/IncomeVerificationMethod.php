<?php

declare(strict_types=1);

namespace App\Nodifi\Enum\Values;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self fullDocumentation()
 * @method static self noDocumentation()
 * @method static self selfDeclaration()
 * @method static self liteDocumentation()
 * @method static bool isFullDocumentation(int|string $value = null)
 * @method static bool isNoDocumentation(int|string $value = null)
 * @method static bool isSelfDeclaration(int|string $value = null)
 * @method static bool isLiteDocumentation(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class IncomeVerificationMethod extends Value
{
    use TriesFromNull;

    protected static function values(): array
    {
        return [
            'fullDocumentation' => 'Full Documentation',
            'noDocumentation' => 'No Documentation',
            'selfDeclaration' => 'Self Declaration',
            'liteDocumentation' => 'Lite Documentation',
        ];
    }
}
