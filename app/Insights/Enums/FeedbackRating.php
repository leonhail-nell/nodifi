<?php

declare(strict_types=1);

namespace App\Insights\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum FeedbackRating: string
{
    use TriesFromNull;

    case Helpful = 'helpful';

    case NotHelpful = 'not-helpful';
}
