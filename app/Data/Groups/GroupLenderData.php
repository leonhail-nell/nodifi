<?php

declare(strict_types=1);

namespace App\Data\Groups;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\LiteralTypeScriptType;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class GroupLenderData extends Data
{
    public function __construct(
        #[LiteralTypeScriptType('Array<string>')]
        public array $topSix,
    ) {
    }

    public static function fromArray(?array $parameters): GroupLenderData
    {
        return new self(
            $parameters['topSix'] ?? []
        );
    }
}
