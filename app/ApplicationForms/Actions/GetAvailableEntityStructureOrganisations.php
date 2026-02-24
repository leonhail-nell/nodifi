<?php

declare(strict_types=1);

namespace App\ApplicationForms\Actions;

use App\Enums\ApplicableEntityType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Part;
use App\Models\Crm\Organisation;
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
        ?Part $parentPart = null,
        ?string $name = null,
        ?string $abn = null,
        ?string $acn = null,
        ?string $kindId = null,
    ): Collection {
        $anyFiltersSet = filled($name) || filled($abn) || filled($acn);

        $normalizedName = filled($name) ? Str::of($name)->trim()->lower()->toString() : null;

        $cyclicBusinessIds = $application->businesses
            ->filter(fn (Business $business) => $business->detectCyclicDependency($parentPart?->child))
            ->pluck('id');

        return match (true) {
            $anyFiltersSet && $isNodifiUser && $brokerGroup->can_access_new_crm => $this->getNewCrmOrganisations(
                $application,
                $brokerGroup,
                $excludeRootBusinesses,
                $cyclicBusinessIds,
                $normalizedName,
                $abn,
                $acn,
                $kindId,
            ),
            default => Business::query()
                ->where('application_id', $application->id)
                ->whereNotNull('kind_id')
                ->when(
                    $cyclicBusinessIds->isNotEmpty(),
                    fn (Builder $q) => $q->whereNotIn('id', $cyclicBusinessIds->all())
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
                    filled($kindId),
                    fn ($q) => $q->where('kind_id', $kindId)
                )
                ->orderBy('business_legal_name')
                ->orderBy('registered_business_name')
                ->take(self::LIMIT)
                ->get()
        };
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, string>  $cyclicBusinessIds
     * @return \Illuminate\Support\Collection<array-key, \stdClass>
     */
    private function getNewCrmOrganisations(
        Application $application,
        Group $brokerGroup,
        bool $excludeRootBusinesses,
        Collection $cyclicBusinessIds,
        ?string $name,
        ?string $abn,
        ?string $acn,
        ?string $kindId,
    ): Collection {
        $orphanedOrganisationIds = Business::query()
            ->where('application_id', $application->id)
            ->whereNotNull('kind_id')
            ->whereNotNull('organisation_id')
            ->whereDoesntHave('parentParts')
            ->select('organisation_id');

        $organisationQuery = Organisation::query()
            ->where('owning_broker_group_id', $brokerGroup->id)
            ->notArchived()
            ->whereNotIn('id', $orphanedOrganisationIds)
            ->select([
                'id',
                DB::raw("'".ApplicableEntityType::Organisation->value."' as entity_type"),
                DB::raw('COALESCE(legal_name, business_name) as name'),
                'abn',
                'acn',
                'kind_id',
                'id as crm_id',
            ])->toBase();

        $businessQuery = Business::query()
            ->where('application_id', $application->id)
            ->whereNotNull('kind_id')
            ->when(
                $cyclicBusinessIds->isNotEmpty(),
                fn (Builder $q) => $q->whereNotIn('id', $cyclicBusinessIds->all())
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
                        fn (Builder $q) => $q->whereIn('id', $organisationQuery->clone()->select('id')
                        ))
            )
            ->select([
                'id',
                DB::raw("'".ApplicableEntityType::Business->value."' as entity_type"),
                DB::raw('COALESCE(business_legal_name, registered_business_name) as name'),
                'abn_number as abn',
                'acn_number as acn',
                'kind_id',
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
                filled($kindId),
                fn ($q) => $q->where('kind_id', $kindId)
            )
            ->orderBy('entity_type')
            ->orderBy('name')
            ->limit(self::LIMIT)
            ->get();
    }
}
