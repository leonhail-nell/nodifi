<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Models\Application\Business;
use App\Nodifi\ModelStore;

final class PartnershipType extends DataTransferObject
{
    public ?string $partnershipName;

    public ?CompanyNameType $companyName;

    public ?CompanyNumberType $companyNumber;

    public ?string $orgRegisteredForGST;

    public static function fromBusiness(Business $business): self
    {
        return new self([
            'UniqueID' => ModelStore::remember($business),
            'partnershipName' => $business->business_legal_name,
            'companyNumber' => CompanyNumberType::fromBusiness($business),
            'orgRegisteredForGST' => YesNo::fromBooleanValue($business->gst_registered)?->value,
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
