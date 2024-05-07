<?php

declare(strict_types=1);

namespace App\Data\GlassGuide;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class GlassGuidePageRequestData extends Data
{
    public function __construct(
        public Optional|string $year,
        public Optional|string $manufacturer,
        public Optional|string $model,
        public Optional|string $variant,
        public Optional|string $nvic,
    ) {
    }
}
