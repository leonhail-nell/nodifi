<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Enums\ListViewOption;
use App\Crm\Enums\TaggedRole;
use App\Crm\Organisations\Data\Responses\OrganisationRowData;
use App\Crm\Organisations\Http\Requests\GetOrganisationsRequest;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\Models\Activity;

class GetOrganisationsController
{
    public function __invoke(GetOrganisationsRequest $request)
    {
        $view = $request->enum('view', ListViewOption::class) ?: ListViewOption::All;
        $user = $request->authenticatedUser();

        return OrganisationRowData::collection(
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
                    fn ($query) => $query->where('created_at', '<=', $request->date('createdTo'))
                )
                ->when(
                    $request->array('entityType'),
                    fn ($query) => $query->whereIn('kind_id', $request->array('entityType'))
                )
                ->when(
                    $request->collect('role')->has(TaggedRole::Client->value),
                    fn ($query) => $query->whereHas(
                        'businesses',
                        fn ($query) => $query
                            ->whereHas(
                                'parentParts',
                                fn ($query) => $query
                                    ->where('kind_id', Kinds\Part::applicant())
                            )
                    )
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
                            $query->orderByRaw('FIELD(id, '.$recentlyViewedIds->map(fn ($id) => "'{$id}'")->implode(',').')');
                        }
                    }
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
                    )
                )

                // TODO: Add filtering by "Primary Contact" once the part tree
                // is in place.

                // TODO: Add filtering by "Supplier" once the contacts
                // relationship is in place.

                // TODO: Add filtering by "Introducer" once the introducer
                // relationship is in place.

                ->when(
                    $request->has('sort'),
                    function (Builder $query) use ($request) {
                        $sortOrder = $request->sortOrder();

                        if ($request->sortField() === 'name') {
                            $query->orderByRaw('COALESCE(legal_name, business_name) '.$sortOrder);
                        } else {
                            $query->orderBy($request->sortField(), $sortOrder);
                        }
                    },
                    fn (Builder $query) => $query->orderByRaw('COALESCE(legal_name, business_name) ASC')
                )
                ->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page(),
                )
        );
    }
}
