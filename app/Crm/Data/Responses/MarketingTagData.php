<?php

declare(strict_types=1);

namespace App\Crm\Data\Responses;

use App\Data\Data;
use App\Models\Crm\MarketingTag;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class MarketingTagData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
    ) {}

    public static function fromMarketingTag(MarketingTag $tag): self
    {
        return new self(
            id: $tag->id,
            name: $tag->name,
        );
    }
}
