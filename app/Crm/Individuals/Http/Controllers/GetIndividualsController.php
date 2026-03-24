<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Enums\ListViewOption;
use App\Crm\Individuals\Data\Responses\IndividualRowData;
use App\Crm\Individuals\Http\Requests\GetIndividualsRequest;
use App\Models\Crm\Individual;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class GetIndividualsController
{
    public function __invoke(
        GetIndividualsRequest $request,
    ) {
        $hasSortParam = $request->has('sort');
        $view = $request->enum('view', ListViewOption::class) ?: ListViewOption::All;
        $user = $request->authenticatedUser();

        return IndividualRowData::collect(
            $user
                ->defaultGroupOrFail()
                ->individuals()
                ->when(
                    $view->isAllIntroducers(),
                    fn (Builder $query) => $query
                        ->select('individuals.*', 'individual_user.user_id as introducer_user_id')
                        ->join('individual_user', 'individuals.id', '=', 'individual_user.individual_id')
                        ->join('users', 'individual_user.user_id', '=', 'users.id')
                        ->join('groups as introducer_groups', 'users.default_group_id', '=', 'introducer_groups.id')
                        ->where('introducer_groups.active', true)
                )
                ->when(
                    $view->isUpcomingBirthdays(),
                    fn (Builder $query) => $query->whereNotNull('date_of_birth')
                )
                ->when(
                    $view->isRecentlyViewed(),
                    function (Builder $query) use ($user, $hasSortParam) {
                        $recentlyViewedIds = Activity::query()
                            ->selectRaw('subject_id, MAX(created_at) as last_viewed_at')
                            ->causedBy($user)
                            ->forEvent('viewed')
                            ->where('subject_type', (new Individual())->getMorphClass())
                            ->where('created_at', '>=', now()->subDays(90))
                            ->groupBy('subject_id')
                            ->orderByDesc('last_viewed_at')
                            ->limit(200)
                            ->pluck('subject_id');

                        $query->whereIn('id', $recentlyViewedIds);

                        if (! $hasSortParam && $recentlyViewedIds->isNotEmpty()) {
                            $query->orderByRaw('FIELD(id, '.$recentlyViewedIds->map(fn ($id) => "'{$id}'")->implode(',').')');
                        }
                    }
                )
                // Common filters
                ->when(
                    $hasSortParam,
                    function (Builder $query) use ($request) {
                        $sortOrder = $request->sortOrder();

                        if ($request->sortField() === 'name') {
                            $query->orderBy('first_name', $sortOrder)->orderBy('last_name', $sortOrder);
                        } else {
                            $query->orderBy($request->sortField(), $sortOrder);
                        }
                    }
                )
                ->when(
                    ! $hasSortParam && ($view->isAll() || $view->isAllIntroducers()),
                    fn (Builder $query) => $query->orderBy('first_name')->orderBy('last_name')
                )
                ->when(
                    ! $hasSortParam && $view->isUpcomingBirthdays(),
                    fn (Builder $query) => $query->orderByRaw('EXTRACT(MONTH FROM date_of_birth) ASC, EXTRACT(DAY FROM date_of_birth) ASC')
                )

                ->when(
                    ! $request->boolean('showArchived'),
                    fn (Builder $query) => $query->notArchived()
                )
                ->when(
                    $request->boolean('showOnlySoleTraders'),
                    fn (Builder $query) => $query->where('is_sole_trader', true)
                )
                ->when(
                    $request->date('createdFrom'),
                    fn (Builder $query) => $query->where('created_at', '>=', $request->date('createdFrom'))
                )
                ->when(
                    $request->date('createdTo'),
                    fn (Builder $query) => $query->where('created_at', '<=', $request->date('createdTo')?->endOfDay())
                )
                ->when(
                    $request->filled('filter'),
                    function (Builder $query) use ($request) {
                        $normalizedFilter = Str::of($request->input('filter') ?: '')
                            ->trim()
                            ->lower();

                        return $query->where(fn ($query) => $query
                            ->orWhereRaw('LOWER(individuals.first_name) LIKE ?', '%'.$normalizedFilter.'%')
                            ->orWhereRaw('LOWER(individuals.last_name) LIKE ?', '%'.$normalizedFilter.'%')
                            ->orWhereRaw('CONCAT(LOWER(individuals.first_name), " ", LOWER(individuals.last_name)) LIKE ?', '%'.$normalizedFilter.'%')
                            ->orWhereRaw('CONCAT(LOWER(individuals.first_name), " ", LOWER(individuals.middle_name), " ", LOWER(individuals.last_name)) LIKE ?', '%'.$normalizedFilter.'%')
                            ->orWhereLike('individuals.phone', '%'.$normalizedFilter.'%')
                            ->orWhereRaw('LOWER(individuals.email) LIKE ?', '%'.$normalizedFilter.'%')
                            ->orWhereRaw('LOWER(individuals.introducer_primary_email) LIKE ?', '%'.$normalizedFilter.'%')
                            ->orWhereRaw('LOWER(individuals.introducer_secondary_email) LIKE ?', '%'.$normalizedFilter.'%')
                            ->orWhereHas('introducerUsers', fn (Builder $q) => $q
                                ->where(fn (Builder $q) => $q
                                    ->orWhereRaw('LOWER(users.first_name) LIKE ?', '%'.$normalizedFilter.'%')
                                    ->orWhereRaw('LOWER(users.last_name) LIKE ?', '%'.$normalizedFilter.'%')
                                    ->orWhereRaw('CONCAT(LOWER(users.first_name), " ", LOWER(users.last_name)) LIKE ?', '%'.$normalizedFilter.'%')
                                )
                            )
                            ->orWhereHas('introducerUsers.defaultGroup.introducerOrganisations', fn (Builder $q) => $q
                                ->where(fn (Builder $q) => $q
                                    ->orWhereRaw('LOWER(organisations.legal_name) LIKE ?', '%'.$normalizedFilter.'%')
                                    ->orWhereRaw('LOWER(organisations.business_name) LIKE ?', '%'.$normalizedFilter.'%')
                                )
                            )
                        );
                    }
                )
                ->with([
                    'people.parentParts',
                    'people.application',
                    'introducerUsers.userSetting',
                    'introducerUsers.defaultGroup.introducerOrganisations',
                    'owner',
                ])
                ->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page(),
                )
                ->through(fn (Individual $individual) => IndividualRowData::fromIndividual(
                    individual: $individual,
                    introducerUser: $view->isAllIntroducers()
                        ? $individual->introducerUsers->firstWhere('id', $individual->getAttribute('introducer_user_id'))
                        : $individual->introducerUsers->first(),
                )),
            PaginatedDataCollection::class
        );
    }
}
