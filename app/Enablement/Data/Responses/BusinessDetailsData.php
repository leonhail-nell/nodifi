<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Models\Application\Business;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BusinessDetailsData extends Data
{
    public function __construct(
        public ?string $abn,
        public ?string $acn,
        public ?CarbonInterface $abnRegistrationDate,
        public ?CarbonInterface $gstRegistrationDate,
        public ?string $natureOfBusiness,
        public ?string $registeredBusinessName,
        public ?string $fullAddress,
        public bool $showAcnNumber = false,
    ) {}

    public static function fromBusiness(Business $business): self
    {
        return new self(
            abn: $business->abn_number,
            acn: $business->acn_number,
            abnRegistrationDate: $business->date_registered_abn,
            gstRegistrationDate: $business->date_registered_gst,
            natureOfBusiness: $business->nature_of_business,
            registeredBusinessName: $business->registered_business_name,
            fullAddress: $business->current_address?->fullAddress(),
            showAcnNumber: $business->isCompany(),
        );
    }
}
