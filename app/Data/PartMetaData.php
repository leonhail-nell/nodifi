<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PartMetaData extends Data
{
    public function __construct(
        public string $purpose = '',
        public string $consolidatedGroupName = '',
    ) {
    }
}
