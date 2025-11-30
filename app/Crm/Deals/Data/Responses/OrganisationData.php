<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Data\Data;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class OrganisationData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $role,
        public readonly string $name,
        public readonly Kinds\Business $type,
        public readonly ?string $abn,
        public readonly ?string $acn,
        /** @var \App\Crm\Enum\TaggedRole[] */
        public readonly array $roles = [],
        /** @var \App\Crm\Deals\Data\Responses\OrganisationData[] */
        public readonly array $relatedOrganisations = [],
    ) {}

    public static function fromOrganisation(Organisation $organisation): self
    {
        return new self(
            id: $organisation->id,
            // TODO: Need to put the actual role here
            role: 'Accountant',
            name: $organisation->display_name,
            type: $organisation->organisation_type,
            abn: $organisation->abn,
            acn: $organisation->acn,
            roles: $organisation->roles->toArray(),
            // TODO: Need to attach related organisations
            relatedOrganisations: [],
        );
    }
}
