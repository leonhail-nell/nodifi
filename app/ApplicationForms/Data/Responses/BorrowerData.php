<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Responses;

use App\ApplicationForms\Enquiry\Enums\CommercialEntityType;
use App\Data\Data;
use App\Enums\CommercialLending\AnzsicDescription;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BorrowerData extends Data
{
    public function __construct(
        public string $id,
        public CommercialEntityType $entityType,
        public string $name,
        public string $abn,
        public string $acn,
        public string $website,
        public string $businessName,
        public string $email,
        public string $phone,
        public string $applicantPartId,
        public ?AnzsicDescription $industry,
        public ?AddressData $primaryBusinessLocation,
    ) {}

    public static function fromEntity(Business|Person $entity): self
    {
        return match (true) {
            $entity instanceof Business => self::fromBusiness($entity),
            default => self::fromPerson($entity),
        };
    }

    public static function fromBusiness(Business $business): self
    {
        return new self(
            id: $business->id,
            entityType: $business->kind ? CommercialEntityType::fromKind($business->kind) : CommercialEntityType::Company,
            abn: $business->abn_number ?: '',
            acn: $business->acn_number ?: '',
            industry: $business->anzsic_code?->toDescription(),
            name: $business->display_name,
            businessName: $business->registered_business_name ?: '',
            website: $business->website ?: '',
            primaryBusinessLocation: AddressData::tryFrom($business->current_address),
            email: '',
            phone: '',
            applicantPartId: $business->parentParts()
                ->firstWhere('kind_id', Kinds\Part::applicant()->value)
                ?->id ?: ''
        );
    }

    public static function fromPerson(Person $person): self
    {
        return new self(
            id: $person->id,
            entityType: $person->is_sole_trader ? CommercialEntityType::SoleTrader : CommercialEntityType::Individual,
            abn: $person->abn ?: '',
            acn: '',
            industry: $person->anzsic_code?->toDescription(),
            name: $person->display_name,
            businessName: '',
            website: '',
            primaryBusinessLocation: filled($person->primaryBusinessLocation) ? AddressData::tryFrom($person->primaryBusinessLocation) : null,
            email: $person->email ?: '',
            phone: $person->mobile_phone ?: '',
            applicantPartId: $person->parentParts()
                ->firstWhere('kind_id', Kinds\Part::applicant()->value)
                ?->id ?: ''
        );
    }
}
