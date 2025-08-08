<?php

declare(strict_types=1);

namespace App\Insights\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Insight: string
{
    case KnowledgeBase = 'KnowledgeBase';

    case Quote = 'Quote';

    case Bid = 'Bid';
}
