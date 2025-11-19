<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Data\Responses;

use App\Data\Data;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IndividualData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly bool $isArchived,
        public readonly bool $isSoleTrader,
        public readonly string $firstName,
        public readonly string $lastName,
        public readonly ?string $middleName,
        public readonly ?string $preferredName,
        public readonly string $name,
        public readonly ?string $phone,
        public readonly ?string $email,
        public readonly ?State $state,
        public readonly ?string $address,
        public readonly ?string $abn,
        public readonly ?string $tradingName,
        public readonly ?CarbonInterface $abnStartDate,
        public readonly ?CarbonInterface $gstRegisteredDate,
        public readonly ?string $businessAddress,
        public readonly int $numberOfEnquiries,
        public readonly Money $totalLending,
        public readonly Money $totalCommission,
        public readonly int $activeLoans,
        /** @var \App\Crm\Individuals\Data\Responses\ApplicationData[] $applications */
        public readonly array $applications,
        /** @var \App\Crm\Individuals\Data\Responses\LoanData[] $loans */
        public readonly array $loans,
        /** @var \App\Crm\Individuals\Data\Responses\RelatedApplicationData[] $relatedApplications */
        public readonly array $relatedApplications,
    ) {}

    public static function fromIndividual(Individual $individual): self
    {
        return new self(
            id: $individual->id,
            isArchived: $individual->is_archived,
            isSoleTrader: $individual->is_sole_trader,
            firstName: $individual->first_name,
            lastName: $individual->last_name,
            middleName: $individual->middle_name,
            preferredName: $individual->preferred_name,
            name: $individual->display_name,
            phone: $individual->phone?->formatted(),
            email: $individual->email,
            state: $individual->residentialAddress?->state
                ? State::from($individual->residentialAddress->state)
                : null,
            address: $individual->residentialAddress?->fullAddress(),
            abn: $individual->abn,
            tradingName: $individual->business_name,
            abnStartDate: $individual->abn_registration_date,
            gstRegisteredDate: $individual->gst_registration_date,
            businessAddress: $individual->primaryBusinessLocation?->fullAddress(),
            numberOfEnquiries: $individual->numberOfEnquiries(),
            totalLending: $individual->totalLending(),
            totalCommission: $individual->totalCommission(),
            activeLoans: $individual->activeLoans(),
            applications: $individual
                ->notWonApplicationsAsApplicant()
                ->map(ApplicationData::fromApplication(...))
                ->values()
                ->toArray(),
            loans: $individual
                ->wonLoansAsApplicant()
                ->map(LoanData::fromLoan(...))
                ->values()
                ->toArray(),
            relatedApplications: $individual
                ->peopleOnRelatedApplications()
                ->map(RelatedApplicationData::fromPerson(...))
                ->values()
                ->toArray(),
        );
    }
}
