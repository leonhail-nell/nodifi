<?php

declare(strict_types=1);

namespace App\Actions\Scenarios;

use App\Actions\Users\GetAccessibleUsers;
use App\Data\Scenarios\ScenarioData;
use App\Http\Requests\Pages\ListApplicationsRequest;
use App\Models\Application\Application;

class ListScenarios
{
    public function __construct(private GetAccessibleUsers $getAccessibleUsers)
    {
    }

    /**
     * @return \Spatie\LaravelData\PaginatedDataCollection<array-key, \App\Data\Scenarios\ScenarioData>
     */
    public function __invoke(ListApplicationsRequest $request)
    {
        $scenarios = Application::scenarios()
            ->with('owner', 'leads')
            ->whereHas('owner', fn ($query) => $query->active()->accessible($request->user()));

        if (filled($request->nameFilter())) {
            $scenarios->whereHas('leads', fn ($query) => $query->where('name', 'like', '%'.$request->nameFilter().'%'));
        }

        if (filled($request->userFilter())) {
            $scenarios->where('owner_user_id', $request->userFilter());
        }

        return ScenarioData::collection($scenarios
            ->orderBy($request->sortField('created_at'), $request->sortOrder())
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page()
            )
        );
    }
}
