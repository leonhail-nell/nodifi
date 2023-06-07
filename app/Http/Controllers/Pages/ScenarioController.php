<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Actions\Scenarios\ListScenarios;
use App\Actions\Users\GetAccessibleUsers;
use App\Http\Requests\Pages\Scenarios\ListScenariosRequest;
use Auth;
use Inertia\Inertia;

class ScenarioController
{
    public function index(
        ListScenariosRequest $request,
        ListScenarios $listScenarios,
        GetAccessibleUsers $getAccessibleUsers
    ) {
        return Inertia::render('Scenarios/ListScenariosPage', [
            'scenarios' => fn () => $listScenarios($request),
            'users' => fn () => $getAccessibleUsers(Auth::user()),
        ]);
    }
}
