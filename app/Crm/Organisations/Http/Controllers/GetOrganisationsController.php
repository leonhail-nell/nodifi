<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Enums\ListViewOption;
use App\Crm\Organisations\Data\Responses\OrganisationRowData;
use App\Crm\Organisations\Http\Requests\GetOrganisationsRequest;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Support\PartTree\PartGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;
use Spatie\LaravelData\PaginatedDataCollection;

class GetOrganisationsController
{
    public function __invoke(GetOrganisationsRequest $request)
    {
        $view = $request->enum('view', ListViewOption::class) ?: ListViewOption::All;
        $user = $request->authenticatedUser();

        return OrganisationRowData::collect(
            $user
                ->defaultGroupOrFail()
                ->organisations()
                ->when(
                    ! $request->boolean('showArchived'),
                    fn ($query) => $query->whereNull('archived_at')
                )
                ->when(
                    $request->date('createdFrom'),
                    fn ($query) => $query->where('created_at', '>=', $request->date('createdFrom'))
                )
                ->when(
                    $request->date('createdTo'),
                    fn ($query) => $query->where('created_at', '<=', $request->date('createdTo')?->endOfDay())
                )
                ->when(
                    $request->array('entityType'),
                    fn ($query) => $query->whereIn('kind_id', $request->array('entityType'))
                )
                ->when(
                    $view->isRecentlyViewed(),
                    function (Builder $query) use ($user) {
                        $recentlyViewedIds = Activity::query()
                            ->selectRaw('subject_id, MAX(created_at) as last_viewed_at')
                            ->causedBy($user)
                            ->forEvent('viewed')
                            ->where('subject_type', (new Organisation())->getMorphClass())
                            ->where('created_at', '>=', now()->subDays(90))
                            ->groupBy('subject_id')
                            ->orderByDesc('last_viewed_at')
                            ->limit(200)
                            ->pluck('subject_id');

                        $query->whereIn('id', $recentlyViewedIds);

                        if ($recentlyViewedIds->isNotEmpty()) {
                            $query->orderByRaw('FIND_IN_SET(id, ?)', [$recentlyViewedIds->implode(',')]);
                        }
                    }
                )
                ->when(
                    $view->isAllIntroducers(),
                    fn (Builder $query) => $query->whereHas('introducerGroup', fn ($query) => $query
                        ->where('active', true)
                    )
                )
                ->when(
                    $request->has('filter'),
                    fn ($query) => $query->where(
                        fn ($query) => $query
                            ->whereRaw('LOWER(legal_name) LIKE ?', ['%'.strtolower($request->input('filter') ?: '').'%'])
                            ->orWhere(
                                fn ($query) => $query
                                    ->whereNull('legal_name')
                                    ->whereRaw('LOWER(business_name) LIKE ?', ['%'.strtolower($request->input('filter') ?: '').'%'])
                            )
                            ->orWhereHas(
                                'childParts',
                                fn (Builder $query) => $query
                                    ->where('child_partable_type', new Individual()->getMorphClass())
                                    ->whereIn('kind_id', collect(PartGroup::primaryContacts())->map(fn ($group) => $group->value))
                                    ->where('priority', '1')
                                    ->whereIn(
                                        'child_partable_id',
                                        Individual::query()
                                            ->select('id')
                                            ->where(
                                                fn (Builder $query) => $query
                                                    ->whereRaw('LOWER(first_name) LIKE ?', ['%'.strtolower($request->input('filter') ?: '').'%'])
                                                    ->orWhereRaw('LOWER(last_name) LIKE ?', ['%'.strtolower($request->input('filter') ?: '').'%'])
                                                    ->orWhereRaw('LOWER(middle_name) LIKE ?', ['%'.strtolower($request->input('filter') ?: '').'%'])
                                                    ->orWhereRaw('LOWER(preferred_name) LIKE ?', ['%'.strtolower($request->input('filter') ?: '').'%'])
                                                    ->orWhereRaw(
                                                        "LOWER(CONCAT(COALESCE(first_name, ''), ' ', COALESCE(last_name, ''))) LIKE ?",
                                                        ['%'.strtolower($request->input('filter') ?: '').'%']
                                                    )
                                            )
                                    )
                            )
                    )
                )
                ->when(
                    $request->has('primaryContact') && $request->collect('primaryContact')->isNotEmpty(),
                    fn ($query) => $query->whereHas(
                        'childParts',
                        fn (Builder $query) => $query
                            ->where('child_partable_type', new Individual()->getMorphClass())
                            ->whereIn('child_partable_id', $request->collect('primaryContact'))
                            ->whereIn('kind_id', collect(PartGroup::primaryContacts())->map(fn ($group) => $group->value))
                            ->where('priority', '1')
                    )
                )
                ->when(
                    $request->has('sort'),
                    function (Builder $query) use ($request) {
                        $sortOrder = $request->sortOrder();

                        if ($request->sortField() === 'name') {
                            $query->orderBy(DB::raw('COALESCE(legal_name, business_name)'), $sortOrder);
                        } else {
                            $query->orderBy($request->sortField(), $sortOrder);
                        }
                    },
                    fn (Builder $query) => $query->orderByRaw('COALESCE(legal_name, business_name) ASC')
                )
                ->when(
                    $view->isAll() || $view->isAllIntroducers(),
                    fn (Builder $query) => $query->with(['owner'])
                )
                ->when(
                    $view->isAllIntroducers(),
                    fn (Builder $query) => $query->with([
                        'introducerGroup',
                        'primaryBusinessLocation',
                    ])
                )
                ->with([
                    'childParts.child',
                ])
                ->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page(),
                )
                ->through(fn (Organisation $organisation) => OrganisationRowData::fromOrganisation($organisation)),
            PaginatedDataCollection::class
        );
    }
}
