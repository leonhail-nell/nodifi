<?php

declare(strict_types=1);

namespace App\Data\Charts;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CategoricalSeriesData extends Data
{
    public function __construct(
        /** @var float[] $values */
        public array $values,
        public float $total,
        public string $label = '',
    ) {}
}
