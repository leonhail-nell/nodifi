<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Data\Responses;

use App\Crm\Data\Responses\MarketingTagData;
use App\Data\Data;
use App\Models\Crm\Individual;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class MarketingData extends Data
{
    public function __construct(
        public readonly bool $marketingConsent,
        public readonly bool $stayingInTouch,
        /** @var MarketingTagData[] */
        public readonly array $tags,
    ) {}

    public static function fromIndividual(Individual $individual): self
    {
        return new self(
            marketingConsent: $individual->marketing_consent,
            stayingInTouch: $individual->staying_in_touch,
            tags: $individual
                ->marketingTags()
                ->orderBy('name')
                ->get()
                ->map(MarketingTagData::fromMarketingTag(...))
                ->all(),
        );
    }
}
