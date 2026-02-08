<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Data\Responses;

use App\Data\Data;
use App\Models\Crm\Organisation;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class OrganisationRowData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $primaryContact,
        public string $type,
        /** @var \App\Crm\Enums\TaggedRole[] $roles */
        public array $roles,
        public bool $isArchived,
        public ?CarbonInterface $createdAt,
        public ?CarbonInterface $updatedAt,
        public string $legalEntityName = '',
        public string $abn = '',
        public string $acn = '',
    ) {}

    public static function fromOrganisation(Organisation $organisation): self
    {
        return new self(
            id: $organisation->id,
            name: $organisation->display_name,
            primaryContact: '',
            type: $organisation->display_type,
            roles: $organisation->roles->all(),
            isArchived: $organisation->isArchived(),
            createdAt: $organisation->created_at,
            updatedAt: $organisation->updated_at,
            legalEntityName: $organisation->legal_name ?: '',
            abn: $organisation->abn ?: '',
            acn: $organisation->acn ?: '',
        );
    }
}
