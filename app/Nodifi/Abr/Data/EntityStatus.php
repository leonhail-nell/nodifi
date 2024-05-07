<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Data;

use App\Nodifi\Abr\Casts\AbrDateCast;
use App\Nodifi\Abr\Enums\EntityStatusCode;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\EnumCast;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class EntityStatus extends Data
{
    #[WithCast(EnumCast::class)]
    public ?EntityStatusCode $entityStatusCode;

    #[WithCast(AbrDateCast::class)]
    public CarbonInterface $effectiveFrom;

    #[WithCast(AbrDateCast::class)]
    public ?CarbonInterface $effectiveTo;
}
