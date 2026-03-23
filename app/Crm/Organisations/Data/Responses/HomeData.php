<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Data\Responses;

use App\Crm\Data\Responses\ApplicationRowData;
use App\Crm\Data\Responses\RelatedApplicationRowData;
use App\Data\Data;
use App\Models\Crm\Organisation;
use App\Models\Crm\RelatedContact;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class HomeData extends Data
{
    public function __construct(
        public int $numberOfEnquiries,
        public Money $totalLending,
        public Money $totalCommission,
        public int $activeLoans,
        public string $address,
        public ?string $phone,
        public ?CarbonInterface $abnRegistrationDate,
        public ?CarbonInterface $gstRegistrationDate,
        public string $businessBackground,

        /** @var \App\Crm\Organisations\Data\Responses\KeyContactRowData[] $keyContacts */
        public array $keyContacts,

        /** @var \App\Crm\Data\Responses\ApplicationRowData[] $applications */
        public array $applications,
        public int $applicationsCount,
        /** @var \App\Crm\Organisations\Data\Responses\LoanRowData[] $loans */
        public array $loans,

        /** @var \App\Crm\Data\Responses\RelatedApplicationRowData[] $relatedApplications */
        public array $relatedApplications,
        public int $relatedApplicationsCount,
    ) {}

    public static function fromOrganisation(Organisation $organisation): self
    {
        $businessesOnApplications = $organisation->businessesOnRelatedApplications()
            ->map(RelatedApplicationRowData::fromBusiness(...));

        $relatedContactsOnApplications = $organisation
            ->relatedContacts
            ->filter(fn (RelatedContact $contact) => $contact->roles->isNotEmpty())
            ->map(RelatedApplicationRowData::fromRelatedContact(...));

        $relatedApplications = $businessesOnApplications
            ->concat($relatedContactsOnApplications)
            ->groupBy('id')
            ->map(fn (Collection $group) => RelatedApplicationRowData::from([
                ...$group->first()?->toArray() ?? [],
                'roles' => $group->flatMap->roles->unique()->values()->all(),
                'lastUpdated' => $group->max('lastUpdated'),
            ]))
            ->sortByDesc('lastUpdated');

        $notWonApplications = $organisation->notWonApplicationsAsApplicant();

        return new self(
            numberOfEnquiries: $organisation
                ->applicationsAsApplicant()
                ->count(),
            totalLending: $organisation->totalLending(),
            totalCommission: $organisation->totalCommission(),
            activeLoans: $organisation->activeLoans(),
            address: $organisation->primaryBusinessLocation?->fullAddress() ?: '',
            phone: $organisation->phone?->formatted(),
            abnRegistrationDate: $organisation->abn_registration_date,
            gstRegistrationDate: $organisation->gst_registration_date,
            businessBackground: $organisation->business_background ?: '',
            keyContacts: $organisation
                ->load('childParts.child')
                ->childParts
                ->filter->isKeyContact()
                ->map(KeyContactRowData::fromPart(...))
                ->values()
                ->all(),
            applications: $notWonApplications
                ->take(5)
                ->sortByDesc('updated_at')
                ->map(ApplicationRowData::fromApplication(...))
                ->values()
                ->all(),
            applicationsCount: $notWonApplications->count(),
            loans: $organisation
                ->wonApplicationsAsApplicant()
                ->sortBy('maturity_date')
                ->map(LoanRowData::fromApplication(...))
                ->values()
                ->all(),
            relatedApplications: $relatedApplications->take(5)->values()->all(),
            relatedApplicationsCount: $relatedApplications->count(),
        );
    }
}
