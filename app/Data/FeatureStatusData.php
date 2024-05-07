<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FeatureStatusData extends Data
{
    public function __construct(
        public bool $enabled,
    ) {
    }
}
