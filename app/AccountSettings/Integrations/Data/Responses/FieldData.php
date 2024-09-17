<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Data\Responses;

use App\AccountSettings\Integrations\Enums\FieldType;
use App\Data\Data;
use RuntimeException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class FieldData extends Data
{
    public function __construct(
        public readonly FieldType $type,
        public readonly string $label,
        public readonly string $name,
        /** @var \App\AccountSettings\Integrations\Data\Responses\FieldOptionData[] */
        public readonly array $options = [],
        public readonly string $value = '',
        public readonly bool $isMaskingInput = false,
    ) {
        if ($isMaskingInput && filled($value)) {
            throw new RuntimeException('A field that masks the input value must not return a value to the front-end!');
        }
    }
}
