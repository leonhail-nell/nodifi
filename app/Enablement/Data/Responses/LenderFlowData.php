<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class LenderFlowData extends Data
{
    public function __construct(
        public string $flow = '',
    ) {}

    public static function fromFlow(?string $flow): self
    {
        return new self(
            flow: $flow ?? '',
        );
    }
}
