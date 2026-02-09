<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BulkResultData extends Data
{
    public function __construct(
        public int $affected,
    ) {}

    public static function fromAffected(int $affected): self
    {
        return new self(affected: $affected);
    }
}
