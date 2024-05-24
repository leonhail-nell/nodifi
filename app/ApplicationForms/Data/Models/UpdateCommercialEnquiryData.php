<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\Enquiry\Data\Responses\CommercialLenderData;
use App\ApplicationForms\Enquiry\Requests\UpdateEnquiryRequest;
use App\Data\Data;
use App\Enums\CommercialLending\ConductRating;
use Spatie\LaravelData\Optional;

class UpdateCommercialEnquiryData extends Data
{
    public function __construct(
        public Optional|string|null $initial_requirements,
        public Optional|string|null $customer_background,
        public Optional|string|null $business_strategy,
        public Optional|string|null $management_experience,
        public Optional|int|null $number_of_employees,
        public Optional|string|null $primary_bank_id,
        public Optional|int|null $tenure_with_primary_bank,
        public Optional|string|null $other_bank,
        public ConductRating|Optional|null $financial_conduct,
        public ConductRating|Optional|null $ato_conduct,
    ) {
    }

    public static function fromUpdateEnquiryRequest(UpdateEnquiryRequest $request): self
    {
        $selectedBank = CommercialLenderData::tryFrom($request->input('lendersBanking.primaryBank'));
        $isOtherBank = $selectedBank?->value === UpdateEnquiryRequest::OTHER_LENDER_VALUE;

        return new static(
            initial_requirements: $request->optional('questionBlock.initialRequirements'),
            customer_background: $request->optional('questionBlock.customerBackground'),
            business_strategy: $request->optional('questionBlock.businessStrategy'),
            management_experience: $request->optional('questionBlock.managementExperience'),
            number_of_employees: $request->optional(
                'questionBlock.numberOfEmployees',
                fn ($value) => intval($value)
            ),
            tenure_with_primary_bank: $request->optional(
                'lendersBanking.yearsWithPrimaryBank',
                fn ($value) => intval($value)
            ),
            financial_conduct: $request->optional(
                'lendersBanking.financialConduct',
                fn ($value) => ConductRating::tryFrom($value)
            ),
            ato_conduct: $request->optional(
                'lendersBanking.atoConduct',
                fn ($value) => ConductRating::tryFrom($value)
            ),
            primary_bank_id: $isOtherBank ? null : $selectedBank?->value,
            other_bank: $isOtherBank ? $selectedBank?->label : null,
        );
    }
}
