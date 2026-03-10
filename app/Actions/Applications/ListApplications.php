<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Data\Applications\ApplicationListData;
use App\Enums\Applications\ApplicationList;
use App\Http\Requests\Pages\ListApplicationsRequest;
use App\Models\Application\Application;
use Illuminate\Database\Eloquent\Builder;
use Spatie\LaravelData\PaginatedDataCollection;

class ListApplications
{
    /**
     * @return \Spatie\LaravelData\PaginatedDataCollection<array-key, \App\Data\Applications\ApplicationListData>
     */
    public function __invoke(ListApplicationsRequest $request, ?ApplicationList $list = null)
    {
        // Overwrite the $list from the `type` parameter in the query string
        $list ??= $request->enum('type', ApplicationList::class);

        $applications = Application::with([
            'owner',
            'lenderSubmissions.lender',
            'assisterSubmissions.assister',
            'people',
            'businesses',
            'leads',
            'loan',
        ])
            ->whereHas('owner', fn ($query) => $query->active()->accessible($request->user()))
            ->when(filled($request->nameFilter()),
                fn (Builder $applications) => $applications->whereNameLike($request->nameFilter())
            )
            ->when(filled($request->userFilter()),
                fn (Builder $applications) => $applications->where('owner_user_id', $request->userFilter())
            )
            // By default filter out all commercial lending applications
            ->when($list !== ApplicationList::CommercialLending,
                fn (Builder $applications) => $applications->whereNot(
                    fn (Builder $applications) => $applications->commercialLending()
                )
            )
            ->when($list, fn (Builder $applications) => $this->filterByApplicationList($applications, $list));

        return ApplicationListData::collect($applications
            ->orderBy($request->sortField('created_at'), $request->sortOrder())
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page()
            )
            ->withQueryString(),
            PaginatedDataCollection::class
        );
    }

    private function filterByApplicationList(Builder $applications, ApplicationList $list): void
    {
        match ($list) {
            ApplicationList::Drafts => $applications->drafts(),
            ApplicationList::Submissions => $applications->submissions(),
            ApplicationList::Settled => $applications->settled(),
            ApplicationList::Lost => $applications->lost(),
            ApplicationList::CommercialLending => $applications->commercialLending()->whereNull('archived_at'),
        };
    }
}
