<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Responses;

use App\Data\Data;
use App\Data\KindData;
use App\Enums\CommercialLending\AnzsicDescription;
use App\Models\Application\Business;
use DateTimeImmutable;

class BusinessData extends Data
{
    public function __construct(
        public string $id,
        public ?KindData $entityType,
        public ?AnzsicDescription $industry,
        public string $abn,
        public string $acn,
        public string $legalEntityName,
        public string $businessName,
        public string $website,
        public ?DateTimeImmutable $abnRegistrationDate,
        public ?DateTimeImmutable $gstRegistrationDate,
        public string $businessNotes,
        public ?AddressData $address,
        public string $financialScorecardId,
    ) {
    }

    public static function fromBusiness(Business $business): self
    {
        return new static(
            $business->id,
            KindData::tryFrom($business->kind),
            $business->anzsic_code?->toDescription(),
            $business->abn_number ?: '',
            $business->acn_number ?: '',
            $business->business_legal_name ?: "Business $business->id",
            $business->registered_business_name ?: '',
            $business->website ?: '',
            $business->date_registered_abn,
            $business->date_registered_gst,
            $business->notes ?: '',
            AddressData::tryFrom($business->current_address),
            $business->financialScorecard()?->id ?: '',
        );
    }
}
