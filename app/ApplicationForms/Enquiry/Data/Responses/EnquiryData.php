<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Data\Responses;

use App\ApplicationForms\Data\Responses\BusinessData;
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
        public ?BusinessData $primaryBorrower,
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
    ) {
    }

    public static function fromApplication(Application $application)
    {
        $application->load('people');

        return new static(
            $application->id,
            $application->guid,
            KeyContactData::collection($application->people->filter->isKeyContact()->values()),
            BusinessData::tryFrom($application->primaryBusiness()),
            $application->commercialEnquiry?->initial_requirements ?: '',
            $application->commercialEnquiry?->customer_background ?: '',
            $application->commercialEnquiry?->business_strategy ?: '',
            $application->commercialEnquiry?->management_experience ?: '',
            $application->commercialEnquiry?->number_of_employees,
            CommercialLenderData::tryFrom($application->commercialEnquiry?->primaryBank ?: $application->commercialEnquiry?->other_bank),
            $application->commercialEnquiry?->tenure_with_primary_bank,
            CommercialLenderData::collection($application->commercialEnquiry?->all_other_lenders ?: []),
            $application->commercialEnquiry?->financial_conduct,
            $application->commercialEnquiry?->ato_conduct,
        );
    }
}
