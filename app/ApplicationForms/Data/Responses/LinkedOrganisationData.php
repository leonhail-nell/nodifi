<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Responses;

use App\Data\Data;
use App\Data\KindData;
use App\Models\Crm\Organisation;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class LinkedOrganisationData extends Data
{
    public function __construct(
        public string $id,
        public string $displayName,
        public ?KindData $entityType,
        public string $abn,
        public string $acn,
    ) {}

    public static function fromOrganisation(Organisation $organisation): self
    {
        return new self(
            id: $organisation->id,
            displayName: $organisation->display_name,
            entityType: KindData::tryFrom($organisation->kind),
            abn: $organisation->abn ?: '',
            acn: $organisation->acn ?: '',
        );
    }

    public static function tryFromOrganisation(?Organisation $organisation): ?self
    {
        if ($organisation === null) {
            return null;
        }

        return self::fromOrganisation($organisation);
    }
}
