<?php

declare(strict_types=1);

namespace App\Crm\Collections\Data\Responses;

use App\Crm\Data\Responses\OwnerData;
use App\Data\Data;
use App\Models\Crm\Collection;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class CollectionData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly ?OwnerData $owner,
        public readonly string $name,
        public readonly ?string $overview,
        public readonly int $numberOfEnquiries,
        public readonly Money $totalLending,
        public readonly Money $totalCommission,
        public readonly int $activeLoans,
        /** @var \App\Crm\Collections\Data\Responses\ApplicationRowData[] $applications */
        public readonly array $applications,
        /** @var \App\Crm\Collections\Data\Responses\LoanRowData[] $loans */
        public readonly array $loans,
    ) {}

    public static function fromCollection(Collection $collection): self
    {
        return new self(
            id: $collection->id,
            owner: OwnerData::tryFromUser($collection->owner),
            name: $collection->name,
            overview: $collection->summary,
            numberOfEnquiries: $collection->numberOfEnquiries(),
            totalLending: $collection->totalLending(),
            totalCommission: $collection->totalCommission(),
            activeLoans: $collection->activeLoans(),
            applications: $collection->notWonApplicationsFromMembersAsApplicant()
                ->map(ApplicationRowData::fromApplication(...))
                ->values()
                ->toArray(),
            loans: $collection->wonLoansFromMembersAsApplicant()
                ->map(LoanRowData::fromLoan(...))
                ->values()
                ->toArray(),
        );
    }
}
