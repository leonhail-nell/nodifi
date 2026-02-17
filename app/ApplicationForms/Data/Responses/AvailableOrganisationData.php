<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Responses;

use App\ApplicationForms\Enums\OrganisationType;
use App\Data\Data;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use stdClass;

#[TypeScript]
final class AvailableOrganisationData extends Data
{
    public function __construct(
        public string $id,
        public OrganisationType $entityType,
        public string $name,
        public string $abn,
        public string $acn,
        public ?Kinds\Business $businessKind,
    ) {}

    public static function fromRow(stdClass $row): self
    {
        return new self(
            id: (string) $row->id,
            entityType: OrganisationType::from($row->entity_type),
            name: $row->name ?? '',
            abn: $row->abn ?? '',
            acn: $row->acn ?? '',
            businessKind: Kinds\Business::tryFrom($row->kind_id ?? ''),
        );
    }

    public static function fromBusiness(Business $business): self
    {
        return new self(
            id: (string) $business->id,
            entityType: OrganisationType::Business,
            name: $business->business_legal_name ?: $business->registered_business_name ?: '',
            abn: $business->abn_number ?: '',
            acn: $business->acn_number ?: '',
            businessKind: $business->kind_type,
        );
    }

    public static function fromBusinessOrRow(Business|stdClass $businessOrRow): self
    {
        return match (true) {
            $businessOrRow instanceof Business => self::fromBusiness($businessOrRow),
            $businessOrRow instanceof stdClass => self::fromRow($businessOrRow),
        };
    }
}
