<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Data\Responses;

use App\Crm\Data\Responses\ApplicationRowData;
use App\Crm\Data\Responses\RelatedApplicationRowData;
use App\Data\Data;
use App\Enums\Leads;
use App\Models\Crm\Individual;
use App\Models\Crm\RelatedContact;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class HomeData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly bool $isArchived,
        public readonly bool $isSoleTrader,
        public readonly string $firstName,
        public readonly ?string $lastName,
        public readonly ?string $middleName,
        public readonly ?string $preferredName,
        public readonly string $name,
        public readonly ?string $phone,
        public readonly ?string $email,
        public readonly ?State $state,
        public readonly ?string $address,
        public readonly ?string $abn,
        public readonly ?string $tradingName,
        public readonly Leads\Source $originalLeadSource,
        public readonly ?CarbonInterface $dateOfBirth,
        public readonly ?CarbonInterface $abnStartDate,
        public readonly ?CarbonInterface $gstRegisteredDate,
        public readonly ?string $businessAddress,
        public readonly int $numberOfEnquiries,
        public readonly Money $totalLending,
        public readonly Money $totalCommission,
        public readonly int $activeLoans,
        /** @var \App\Crm\Data\Responses\ApplicationRowData[] $applications */
        public readonly array $applications,
        public readonly int $applicationsCount,
        /** @var \App\Crm\Individuals\Data\Responses\LoanRowData[] $loans */
        public readonly array $loans,
        /** @var \App\Crm\Data\Responses\RelatedApplicationRowData[] $relatedApplications */
        public readonly array $relatedApplications,
        public readonly int $relatedApplicationsCount,
    ) {}

    public static function fromIndividual(Individual $individual): self
    {
        $peopleOnRelatedApplications = $individual->peopleOnRelatedApplications()
            ->map(RelatedApplicationRowData::fromPerson(...));

        $relatedContactsOnApplications = $individual
            ->relatedContacts
            ->filter(fn (RelatedContact $contact) => $contact->roles->isNotEmpty())
            ->map(RelatedApplicationRowData::fromRelatedContact(...));

        $relatedApplications = $peopleOnRelatedApplications
            ->concat($relatedContactsOnApplications)
            ->groupBy('id')
            ->map(fn (Collection $group) => RelatedApplicationRowData::from([
                ...$group->first()?->toArray() ?? [],
                'roles' => $group->flatMap->roles->unique()->values()->all(),
                'lastUpdated' => $group->max('lastUpdated'),
            ]))->sortByDesc('lastUpdated');

        $notWonApplications = $individual->notWonApplicationsAsApplicant();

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
            state: State::tryFrom($individual->residentialAddress?->state),
            address: $individual->residentialAddress?->fullAddress(),
            abn: $individual->abn,
            tradingName: $individual->business_name,
            originalLeadSource: $individual->original_lead_source,
            dateOfBirth: $individual->date_of_birth,
            abnStartDate: $individual->abn_registration_date,
            gstRegisteredDate: $individual->gst_registration_date,
            businessAddress: $individual->primaryBusinessLocation?->fullAddress(),
            numberOfEnquiries: $individual->numberOfEnquiries(),
            totalLending: $individual->totalLending(),
            totalCommission: $individual->totalCommission(),
            activeLoans: $individual->activeLoans(),
            applications: $notWonApplications
                ->sortBy([['updated_at', 'desc'], ['id', 'asc']])
                ->take(5)
                ->map(ApplicationRowData::fromApplication(...))
                ->values()
                ->all(),
            applicationsCount: $notWonApplications->count(),
            loans: $individual
                ->wonLoansAsApplicant()
                ->sortBy('maturity_date')
                ->map(LoanRowData::fromLoan(...))
                ->values()
                ->all(),
            relatedApplications: $relatedApplications->take(5)->values()
                ->all(),
            relatedApplicationsCount: $relatedApplications->count(),
        );
    }
}
