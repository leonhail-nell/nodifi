<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Individuals\Data\Responses\IndividualRowData;
use App\Crm\Individuals\Enum\IndividualListView;
use App\Crm\Individuals\Http\Requests\GetIndividualsRequest;
use Illuminate\Database\Eloquent\Builder;
use RuntimeException;

final readonly class GetIndividualsController
{
    public function __invoke(
        GetIndividualsRequest $request,
    ) {
        throw_if(
            is_null($request->authenticatedUser()->defaultGroup),
            new RuntimeException()
        );

        $view = $request->enum('view', IndividualListView::class) ?: IndividualListView::AllIndividuals;

        return IndividualRowData::collection(
            $request
                ->authenticatedUser()
                ->defaultGroup
                ->individuals()
                ->when(
                    $view->isAllIndividuals(),
                    // Technically ordering is meant to be by display_name, but this is an attribute, and as display_name
                    // is composed with the first_name first, and as first_name is required, functionally, this is the same
                    fn (Builder $query) => $query->orderBy('first_name')->orderBy('last_name')
                )
                ->when(
                    $view->isAllIntroducers(),
                    // Technically ordering is meant to be by display_name, but this is an attribute, and as display_name
                    // is composed with the first_name first, and as first_name is required, functionally, this is the same
                    // TODO: probably need more filtering here for this view
                    fn (Builder $query) => $query->orderBy('first_name')->orderBy('last_name')
                )
                ->when(
                    $view->isUpcomingBirthdays(),
                    fn (Builder $query) => $query->orderByRaw('EXTRACT(MONTH FROM date_of_birth) ASC, EXTRACT(DAY FROM date_of_birth) ASC')
                )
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
                    $request->has('search'),
                    fn (Builder $query) => $query->where(fn (Builder $query) => $query
                        ->orWhereRaw('LOWER(first_name) LIKE ?', '%'.strtolower($request->input('search', '')).'%')
                        ->orWhereRaw('LOWER(middle_name) LIKE ?', '%'.strtolower($request->input('search', '')).'%')
                        ->orWhereRaw('LOWER(last_name) LIKE ?', '%'.strtolower($request->input('search', '')).'%')
                        ->orWhereLike('phone', '%'.$request->input('search', '').'%')
                        ->orWhereRaw('LOWER(email) LIKE ?', '%'.strtolower($request->input('search', '')).'%')
                    )
                )
                ->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page(),
                )
        );
    }
}
