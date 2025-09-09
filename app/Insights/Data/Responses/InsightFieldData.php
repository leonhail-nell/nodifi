<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class InsightFieldData extends Data
{
    public function __construct(
        public string $field,
        public ?string $value,
    ) {}
}
