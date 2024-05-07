<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Data;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class EntityType extends Data
{
    public ?string $entityTypeCode;

    public ?string $entityDescription;
}
