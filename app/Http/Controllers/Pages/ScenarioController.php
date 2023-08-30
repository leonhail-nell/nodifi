<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Actions\Scenarios\ListScenarios;
use App\Actions\Scenarios\StoreScenario;
use App\Actions\Users\GetAccessibleUsers;
use App\Enums\NotificationType;
use App\Http\Requests\Pages\Scenarios\ListScenariosRequest;
use App\Http\Requests\Pages\Scenarios\StoreScenarioRequest;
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

    public function create(
        GetAccessibleUsers $getAccessibleUsers
    ) {
        return Inertia::render('Scenarios/CreateScenarioPage', [
            'accessibleUsers' => fn () => $getAccessibleUsers(Auth::user()),
        ]);
    }

    public function store(
        StoreScenarioRequest $request,
        StoreScenario $storeScenario
    ) {
        return back()->withNotification(
            NotificationType::Success,
            sprintf('Scenario "%s" Created', $storeScenario($request)->leads->first()->name),
            'Your new scenario will be visible in MyApps.'
        );
    }
}
