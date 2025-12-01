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
        /** @var \App\Crm\Enum\TaggedRole[] */
        public readonly array $roles = [],
        /** @var \App\Crm\Deals\Data\Responses\RelatedOrganisationData[] */
        public readonly array $relatedOrganisations = [],
    ) {}

    public static function fromIndividual(Individual $individual): self
    {
        return new self(
            id: $individual->id,
            name: $individual->display_name,
            phone: $individual->phone->formatted(),
            email: $individual->email,
            // TODO: Need to figure out Individual Roles
            roles: [],
            // TODO: Need to attach related organisations
            relatedOrganisations: collect()->map(RelatedOrganisationData::fromOrganisation(...))->toArray(),
        );
    }
}
