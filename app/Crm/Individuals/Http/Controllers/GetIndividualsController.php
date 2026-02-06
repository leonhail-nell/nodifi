<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Individuals\Data\Responses\IndividualRowData;
use App\Crm\Individuals\Enum\IndividualListView;
use App\Crm\Individuals\Http\Requests\GetIndividualsRequest;
use Illuminate\Database\Eloquent\Builder;

final readonly class GetIndividualsController
{
    public function __invoke(
        GetIndividualsRequest $request,
    ) {
        $view = $request->enum('view', IndividualListView::class) ?: IndividualListView::AllIndividuals;
        $hasSortParam = $request->has('sort');

        return IndividualRowData::collection(
            $request
                ->authenticatedUser()
                ->defaultGroupOrFail()
                ->individuals()
                ->when(
                    $view->isAllIntroducers(),
                    // TODO: View logic is being applied on a different PR
                    fn (Builder $query) => $query
                )
                ->when(
                    $view->isUpcomingBirthdays(),
                    fn (Builder $query) => $query->whereNotNull('date_of_birth')
                )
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
                    ! $hasSortParam && ($view->isAllIndividuals() || $view->isAllIntroducers()),
                    fn (Builder $query) => $query->orderBy('first_name')->orderBy('last_name')
                )
                ->when(
                    ! $hasSortParam && $view->isUpcomingBirthdays(),
                    fn (Builder $query) => $query->orderByRaw('EXTRACT(MONTH FROM date_of_birth) ASC, EXTRACT(DAY FROM date_of_birth) ASC')
                )
                // Common filters
                ->when(
                    ! $request->boolean('showArchived'),
                    fn (Builder $query) => $query->whereNull('archived_at')
                )
                ->when(
                    $request->date('createdFrom'),
                    fn (Builder $query) => $query->where('created_at', '>=', $request->date('createdFrom'))
                )
                ->when(
                    $request->date('createdTo'),
                    fn (Builder $query) => $query->where('created_at', '<=', $request->date('createdTo'))
                )
                ->when(
                    $request->has('filter'),
                    fn (Builder $query) => $query->where(fn (Builder $query) => $query
                        ->orWhereRaw('LOWER(first_name) LIKE ?', '%'.strtolower($request->input('filter', '')).'%')
                        ->orWhereRaw('LOWER(middle_name) LIKE ?', '%'.strtolower($request->input('filter', '')).'%')
                        ->orWhereRaw('LOWER(last_name) LIKE ?', '%'.strtolower($request->input('filter', '')).'%')
                        ->orWhereLike('phone', '%'.$request->input('filter', '').'%')
                        ->orWhereRaw('LOWER(email) LIKE ?', '%'.strtolower($request->input('filter', '')).'%')
                    )
                )
                ->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page(),
                )
        );
    }
}
