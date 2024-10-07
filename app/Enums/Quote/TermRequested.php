<?php

declare(strict_types=1);

namespace App\Enums\Quote;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum TermRequested: int
{
    use TriesFromNull;

    case TERM_12_MONTHS = 12;

    case TERM_24_MONTHS = 24;

    case TERM_36_MONTHS = 36;

    case TERM_48_MONTHS = 48;

    case TERM_60_MONTHS = 60;

    case TERM_72_MONTHS = 72;

    case TERM_84_MONTHS = 84;
}
