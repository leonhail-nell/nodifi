<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Data\Responses;

use App\ApplicationForms\Data\Responses\BorrowerData;
use App\Data\Data;
use App\Enums\CommercialLending\ConductRating;
use App\Models\Application\Application;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class EnquiryData extends Data
{
    public function __construct(
        public ?string $id,
        public ?string $applicationGuid,
        #[DataCollectionOf(KeyContactData::class)]
        public ?DataCollection $keyContacts,
        public ?BorrowerData $primaryBorrower,
        public string $initialRequirements,
        public string $customerBackground,
        public string $businessStrategy,
        public string $managementExperience,
        public ?int $numberOfEmployees,
        public ?CommercialLenderData $primaryBank,
        public ?int $tenureWithBank,
        #[DataCollectionOf(CommercialLenderData::class)]
        public ?DataCollection $otherLenders,
        public ?ConductRating $financialConduct,
        public ?ConductRating $atoConduct,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $application->load('people');

        return new self(
            id: $application->id,
            applicationGuid: $application->guid,
            keyContacts: KeyContactData::collect($application->people->filter->isKeyContact()->values(), DataCollection::class),
            primaryBorrower: BorrowerData::tryFrom($application->primaryBusiness() ?: $application->primaryApplicant()),
            initialRequirements: $application->commercialEnquiry?->initial_requirements ?: '',
            customerBackground: $application->commercialEnquiry?->customer_background ?: '',
            businessStrategy: $application->commercialEnquiry?->business_strategy ?: '',
            managementExperience: $application->commercialEnquiry?->management_experience ?: '',
            numberOfEmployees: $application->commercialEnquiry?->number_of_employees,
            primaryBank: CommercialLenderData::tryFrom($application->commercialEnquiry?->primaryBank ?: $application->commercialEnquiry?->other_bank),
            tenureWithBank: $application->commercialEnquiry?->tenure_with_primary_bank,
            otherLenders: CommercialLenderData::collect($application->commercialEnquiry?->all_other_lenders ?: [], DataCollection::class),
            financialConduct: $application->commercialEnquiry?->financial_conduct,
            atoConduct: $application->commercialEnquiry?->ato_conduct,
        );
    }
}
