<?php

declare(strict_types=1);

namespace App\Insights\Enums;

use App\Models\Application\Contracts\CanHaveInsights;
use App\Models\Model;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use RuntimeException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ForEntity: string
{
    case Person = 'person';

    public static function fromModel(Model&CanHaveInsights $hasInsights): self
    {
        return match ($hasInsights->getMorphClass()) {
            'people' => self::Person,
            default => throw new RuntimeException(sprintf('Mapping insights from a `%s` entity is not supported', $hasInsights->getMorphClass())),
        };
    }
}
