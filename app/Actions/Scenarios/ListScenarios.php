<?php

declare(strict_types=1);

namespace App\Actions\Scenarios;

use App\Actions\Users\GetAccessibleUsers;
use App\Data\Scenarios\ScenarioData;
use App\Http\Requests\Pages\Scenarios\ListScenariosRequest;
use App\Models\Application\Application;

class ListScenarios
{
    public function __construct(private GetAccessibleUsers $getAccessibleUsers)
    {
    }

    /**
     * @return \Spatie\LaravelData\PaginatedDataCollection<array-key, \App\Data\Scenarios\ScenarioData>
     */
    public function __invoke(ListScenariosRequest $request)
    {
        $scenarios = Application::scenarios()
            ->with('owner', 'leads')
            ->whereHas('owner', fn ($query) => $query->active())
            ->whereIn('owner_user_id', $this->getAccessibleUsers->__invoke($request->user())->toCollection()->pluck('id'));

        if ($request->filled('filter')) {
            $scenarios->whereHas('leads', fn ($query) => $query->where('name', 'like', '%'.$request->input('filter').'%'));
        }

        if ($request->filled('user')) {
            $scenarios->where('owner_user_id', $request->input('user'));
        }

        return ScenarioData::collection($scenarios
            ->orderBy($request->sortField('created_at'), $request->sortOrder())
            ->paginate(
                perPage: $request->perPage(),
                page: $request->page()
            )
        );
    }
}
