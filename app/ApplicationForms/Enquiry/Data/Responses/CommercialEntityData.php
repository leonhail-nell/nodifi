<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Data\Responses;

use App\ApplicationForms\People\Data\Responses\AddressData;
use App\Data\Data;
use App\Data\KindData;
use App\Enums\CommercialLending\AnzsicCode;
use App\Models\Application\Business;
use DateTimeImmutable;

class CommercialEntityData extends Data
{
    public function __construct(
        public string $id,
        public ?KindData $entityType,
        public ?AnzsicCode $industry,
        public string $abn,
        public string $acn,
        public string $businessLegalName,
        public string $registeredBusinessName,
        public string $website,
        public ?DateTimeImmutable $abnRegisteredDate,
        public ?DateTimeImmutable $gstRegisteredDate,
        public string $businessNotes,
        public ?AddressData $address,
    ) {
    }

    public static function fromBusiness(Business $business): self
    {
        return new static(
            $business->id,
            KindData::tryFrom($business->kind),
            AnzsicCode::tryFromNull($business->anzsic_code),
            $business->abn_number ?: '',
            $business->acn_number ?: '',
            $business->business_legal_name ?: '',
            $business->registered_business_name ?: '',
            $business->website ?: '',
            $business->date_registered_abn,
            $business->date_registered_gst,
            $business->notes ?: '',
            AddressData::tryFrom($business->current_address),
        );
    }
}
