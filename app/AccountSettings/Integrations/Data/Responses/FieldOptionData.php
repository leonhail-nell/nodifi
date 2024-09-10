<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Data\Responses;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class FieldOptionData extends Data
{
    public function __construct(
        public readonly string $label,
        public readonly string $value,
    ) {}
}
