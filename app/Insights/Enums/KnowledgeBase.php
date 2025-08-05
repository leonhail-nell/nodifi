<?php

declare(strict_types=1);

namespace App\Insights\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Illuminate\Support\Facades\Config;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum KnowledgeBase: string
{
    use TriesFromNull;

    case LenderFacets = 'LenderFacets';

    public static function default(): self
    {
        return KnowledgeBase::LenderFacets;
    }

    public function toBedrockKnowledgeBaseId(): string
    {
        return match ($this) {
            self::LenderFacets => Config::get('services.insights.bedrock.knowledge_base.lender_facets'),
        };
    }
}
