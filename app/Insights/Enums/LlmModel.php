<?php

declare(strict_types=1);

namespace App\Insights\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum LlmModel: string
{
    use TriesFromNull;

    case ClaudeSonnet35 = 'ClaudeSonnet35';

    case ClaudeSonnet37 = 'ClaudeSonnet37';

    case ClaudeSonnet4 = 'ClaudeSonnet4';

    public static function default(): self
    {
        return self::ClaudeSonnet35;
    }

    public function toBedrockModelId(): string
    {
        return match ($this) {
            self::ClaudeSonnet35 => 'apac.anthropic.claude-3-5-sonnet-20241022-v2:0',
            self::ClaudeSonnet37 => 'apac.anthropic.claude-3-7-sonnet-20250219-v1:0',
            self::ClaudeSonnet4 => 'apac.anthropic.claude-sonnet-4-20250514-v1:0',
        };
    }
}
