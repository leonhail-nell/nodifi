<?php

declare(strict_types=1);

namespace App\ApplicationForms\Actions;

use App\Enums\ApplicableEntityType;
use App\Enums\TrustType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Part;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final readonly class GetAvailableEntityStructureOrganisations
{
    private const int LIMIT = 100;

    /**
     * @return \Illuminate\Support\Collection<array-key, \stdClass>|\Illuminate\Support\Collection<array-key, Business>
     */
    public function __invoke(
        Application $application,
        Group $brokerGroup,
        bool $isNodifiUser = false,
        bool $excludeRootBusinesses = false,
        ?string $name = null,
        ?Kinds\Business $entityType = null,
        ?string $abn = null,
        ?string $acn = null,
        ?Part $parentPart = null,
        ?string $partKindId = null,
        ?TrustType $trustType = null,
    ): Collection {
        // By default, only return businesses already on the application.
        // CRM organisations are included only when a search filter is applied.
        $anyFiltersSet = filled($name) || filled($abn) || filled($acn) || filled($entityType) || filled($trustType);
        $normalizedName = filled($name) ? Str::of($name)->trim()->lower()->toString() : null;
        $excludedBusinessIds = $this->getExcludedBusinessIds($application, $parentPart, $partKindId);

        return match (true) {
            $anyFiltersSet && $isNodifiUser && $brokerGroup->can_access_new_crm => $this->getNewCrmOrganisations(
                $application,
                $brokerGroup,
                $excludeRootBusinesses,
                $excludedBusinessIds,
                $normalizedName,
                $entityType,
                $abn,
                $acn,
                $parentPart,
                $partKindId,
                $trustType,
            ),
            default => Business::query()
                ->where('application_id', $application->id)
                ->whereNotNull('kind_id')
                ->when(
                    $excludedBusinessIds->isNotEmpty(),
                    fn (Builder $q) => $q->whereNotIn('id', $excludedBusinessIds->all())
                )
                ->when(
                    $excludeRootBusinesses,
                    fn (Builder $q) => $q->whereNotIn(
                        'id',
                        $application->loanOrFail()
                            ->childParts()
                            ->where('child_partable_type', Business::make()->getMorphClass())
                            ->select('child_partable_id')
                    )
                )
                ->when(
                    filled($normalizedName),
                    fn ($q) => $q->whereRaw('LOWER(COALESCE(business_legal_name, registered_business_name)) LIKE ?', ['%'.$normalizedName.'%'])
                )
                ->when(
                    filled($abn),
                    fn ($q) => $q->where('abn_number', 'LIKE', $abn.'%')
                )
                ->when(
                    filled($acn), fn ($q) => $q->where('acn_number', 'LIKE', $acn.'%')
                )
                ->when(
                    filled($entityType?->value),
                    fn ($q) => $q->where('kind_id', $entityType?->value)
                )
                ->when(
                    filled($trustType),
                    fn ($q) => $q->where('trust_type', $trustType?->value)
                )
                ->orderBy('business_legal_name')
                ->orderBy('registered_business_name')
                ->take(self::LIMIT)
                ->get()
        };
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, int>  $excludedBusinessIds
     * @return \Illuminate\Support\Collection<array-key, \stdClass>
     */
    private function getNewCrmOrganisations(
        Application $application,
        Group $brokerGroup,
        bool $excludeRootBusinesses,
        Collection $excludedBusinessIds,
        ?string $name,
        ?Kinds\Business $entityType,
        ?string $abn,
        ?string $acn,
        ?Part $parentPart,
        ?string $partKindId,
        ?TrustType $trustType = null,
    ): Collection {
        // Exclude organisations already linked to a business on this application,
        // otherwise they would appear as duplicates in the union query below.
        $excludedOrganisations = Business::query()
            ->where('application_id', $application->id)
            ->whereNotNull('kind_id')
            ->whereNotNull('organisation_id')
            ->where(fn (Builder $q) => $q
                ->where(fn (Builder $q) => $q
                    ->whereHas('parentParts', function (Builder $q) use ($parentPart, $partKindId) {
                        $q->when(
                            filled($parentPart) && filled($partKindId),
                            callback: fn ($query) => $query->where('parent_partable_id', $parentPart?->child_partable_id)
                                ->where('parent_partable_type', $parentPart?->child_partable_type)
                                ->where('kind_id', $partKindId)
                        );
                    })
                    ->orWhereDoesntHave('parentParts')
                )
                ->when(
                    $excludedBusinessIds->isNotEmpty(),
                    fn (Builder $q) => $q->orWhereIn('id', $excludedBusinessIds->all())
                )
            )
            ->select('organisation_id');

        $organisationQuery = Organisation::query()
            ->where('owning_broker_group_id', $brokerGroup->id)
            ->notArchived()
            ->whereNotIn('id', $excludedOrganisations)
            ->select([
                'id',
                DB::raw("'".ApplicableEntityType::Organisation->value."' as entity_type"),
                DB::raw('COALESCE(legal_name, business_name) as name'),
                'abn',
                'acn',
                'kind_id',
                'trust_type',
                'id as crm_id',
            ])->toBase();

        $businessQuery = Business::query()
            ->where('application_id', $application->id)
            ->whereNotNull('kind_id')
            ->when(
                $excludedBusinessIds->isNotEmpty(),
                fn (Builder $q) => $q->whereNotIn('id', $excludedBusinessIds->all())
            )
            ->when(
                $excludeRootBusinesses,
                fn (Builder $q) => $q->whereNotIn(
                    'id',
                    $application->loanOrFail()
                        ->childParts()
                        ->where('child_partable_type', Business::make()->getMorphClass())
                        ->select('child_partable_id')
                )
            )
            ->where(
                fn (Builder $q) => $q->whereNull('organisation_id')
                    ->orWhereDoesntHave(
                        'organisation',
                        fn (Builder $q) => $q->whereIn('id', $organisationQuery->clone()->select('id'))
                    )
            )
            ->select([
                'id',
                DB::raw("'".ApplicableEntityType::Business->value."' as entity_type"),
                DB::raw('COALESCE(business_legal_name, registered_business_name) as name'),
                'abn_number as abn',
                'acn_number as acn',
                'kind_id',
                'trust_type',
                'organisation_id as crm_id',
            ])->toBase();

        return DB::query()
            ->fromSub(
                $businessQuery->unionAll($organisationQuery),
                'available_organisations',
            )
            ->when(
                filled($name),
                fn ($q) => $q->whereRaw('LOWER(name) LIKE ?', ['%'.$name.'%'])
            )
            ->when(
                filled($abn),
                fn ($q) => $q->where('abn', 'LIKE', $abn.'%')
            )
            ->when(
                filled($acn), fn ($q) => $q->where('acn', 'LIKE', $acn.'%')
            )
            ->when(
                filled($entityType?->value),
                fn ($q) => $q->where('kind_id', $entityType?->value)
            )
            ->when(
                filled($trustType),
                fn ($q) => $q->where('trust_type', $trustType?->value)
            )
            ->orderBy('entity_type')
            ->orderBy('name')
            ->limit(self::LIMIT)
            ->get();
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, int>
     */
    private function getExcludedBusinessIds(Application $application, ?Part $parentPart, ?string $partKindId = null): Collection
    {
        if (is_null($parentPart)) {
            return collect();
        }

        $cyclicIds = $application->businesses
            ->filter(fn (Business $business) => $business->detectCyclicDependency($parentPart->child))
            ->pluck('id');

        // Exclude businesses already attached to this parent under the same part kind,
        // preventing the same entity from being added to the same relationship twice.
        $alreadyAttachedIds = filled($partKindId)
            ? Part::query()
                ->where('parent_partable_id', $parentPart->child_partable_id)
                ->where('parent_partable_type', $parentPart->child_partable_type)
                ->where('child_partable_type', Business::make()->getMorphClass())
                ->where('kind_id', $partKindId)
                ->pluck('child_partable_id')
            : collect();

        return $cyclicIds->merge($alreadyAttachedIds)->unique()->values();
    }
}
