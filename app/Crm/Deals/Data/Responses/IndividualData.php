<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Data\Data;
use App\Models\Crm\Individual;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IndividualData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly ?string $phone,
        public readonly ?string $email,
        /** @var \App\Crm\Deals\Data\Responses\KeyContactOfOrganisationData[] */
        public readonly array $keyContactOf = [],
    ) {}

    public static function fromIndividual(Individual $individual): self
    {
        return new self(
            id: $individual->id,
            name: $individual->display_name,
            phone: $individual->phone?->value(),
            email: $individual->email,
            keyContactOf: $individual
                ->keyContactOf()
                ->map(KeyContactOfOrganisationData::fromOrganisation(...))
                ->values()
                ->all()
        );
    }
}
