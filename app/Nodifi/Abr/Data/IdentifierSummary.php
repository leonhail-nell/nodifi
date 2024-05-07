<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Data;

use App\Nodifi\Abr\Enums\EntityStatusCode;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\EnumCast;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IdentifierSummary extends Data
{
    public ?string $identifierValue;

    #[WithCast(EnumCast::class)]
    public ?EntityStatusCode $identifierStatus;
}
