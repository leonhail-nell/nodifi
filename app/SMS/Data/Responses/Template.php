<?php

declare(strict_types=1);

namespace App\SMS\Data\Responses;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Template extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $text,
    ) {
    }
}
