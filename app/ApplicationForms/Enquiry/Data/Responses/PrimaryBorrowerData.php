<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Data\Responses;

use App\ApplicationForms\Data\Responses\AddressData;
use App\ApplicationForms\Enquiry\Enums\CommercialEntityType;
use App\Data\Data;
use App\Enums\CommercialLending\AnzsicDescription;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PrimaryBorrowerData extends Data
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
        public ?AnzsicDescription $industry,
        public ?AddressData $primaryBusinessLocation,
    ) {}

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
        );
    }
}
