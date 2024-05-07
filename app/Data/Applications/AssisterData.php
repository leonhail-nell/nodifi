<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Models\Application\Assister;
use App\Nodifi\Enum\Values;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AssisterData extends Data
{
    public function __construct(
        public string $name,
        public Values\Assister $slug,
    ) {
    }

    public static function fromAssister(Assister $assister): self
    {
        return new self(
            $assister->name,
            $assister->slug
        );
    }
}
