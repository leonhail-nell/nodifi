<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Data\Applications\ApplicationListData;
use App\Enums\Applications\ApplicationList;
use App\Http\Requests\Pages\ListApplicationsRequest;
use App\Models\Application\Application;
use Illuminate\Database\Eloquent\Builder;

class ListApplications
{
    /**
     * @return \Spatie\LaravelData\PaginatedDataCollection<array-key, \App\Data\Scenarios\ApplicationData>
     */
    public function __invoke(ListApplicationsRequest $request, ApplicationList $list)
    {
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
            ->notCommercialLending();

        if (filled($request->nameFilter())) {
            $applications->whereNameLike($request->nameFilter());
        }

        if (filled($request->userFilter())) {
            $applications->where('owner_user_id', $request->userFilter());
        }

        $this->filterByApplicationList($applications, $list);

        return ApplicationListData::collection($applications
            ->orderBy($request->sortField('created_at'), $request->sortOrder())
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page()
            )
        );
    }

    private function filterByApplicationList(Builder $query, ApplicationList $list): void
    {
        switch ($list) {
            case ApplicationList::drafts:
                $query->drafts();
                break;
            case ApplicationList::submissions:
                $query->submissions();
                break;
            case ApplicationList::settled:
                $query->settled();
                break;
            case ApplicationList::lost:
                $query->lost();
                break;
            case ApplicationList::archived:
                $query->archived();
                break;
        }
    }
}
