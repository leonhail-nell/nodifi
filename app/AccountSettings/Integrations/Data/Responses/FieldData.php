<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Data\Responses;

use App\AccountSettings\Integrations\Enums\FieldType;
use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class FieldData extends Data
{
    public function __construct(
        public readonly FieldType $type,
        public readonly string $label,
        public readonly string $name,
        public readonly string $value,
        public readonly string $placeholder,
        /** @var \App\AccountSettings\Integrations\Data\Responses\FieldOptionData[] */
        public readonly array $options = [],
    ) {}
}
