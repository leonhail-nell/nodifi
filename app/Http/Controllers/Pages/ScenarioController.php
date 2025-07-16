<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Actions\Scenarios\ConvertToApplication;
use App\Actions\Scenarios\ListScenarios;
use App\Actions\Scenarios\StoreScenario;
use App\Actions\Users\GetAccessibleUsers;
use App\Data\Scenarios\ScenarioData;
use App\Data\UserListData;
use App\Enums\NotificationType;
use App\Http\Requests\Pages\Scenarios\ConvertToApplicationRequest;
use App\Http\Requests\Pages\Scenarios\ListScenariosRequest;
use App\Http\Requests\Pages\Scenarios\StoreScenarioRequest;
use App\Models\Application\Application;
use Inertia\Inertia;

class ScenarioController
{
    public function index(
        ListScenariosRequest $request,
        ListScenarios $listScenarios,
        GetAccessibleUsers $getAccessibleUsers,
    ) {
        return Inertia::render('Scenarios/ListScenariosPage', [
            'scenarios' => fn () => $listScenarios($request),
            'users' => fn () => $getAccessibleUsers->__invoke($request->authenticatedUser())->map(UserListData::fromUser(...)),
        ]);
    }

    public function create()
    {
        return Inertia::render('Scenarios/CreateScenarioPage');
    }

    public function store(
        StoreScenarioRequest $request,
        StoreScenario $storeScenario,
    ) {
        return back()->withNotification(
            NotificationType::Success,
            sprintf('Scenario "%s" Created', $storeScenario($request)->leads->first()->name),
            'Your new scenario will be visible in MyApps.'
        );
    }

    public function showConvert(Application $application)
    {
        return Inertia::render('Scenarios/ConvertToApplicationPage', [
            'scenario' => ScenarioData::from($application),
        ]);
    }

    public function convert(
        ConvertToApplicationRequest $request,
        Application $application,
        ConvertToApplication $convertToApplication,
    ) {
        return redirect(route('inertia.applications.drafts'))->withNotification(
            NotificationType::Success,
            sprintf(
                'Scenario "%s" Converted to Application',
                $convertToApplication($request, $application)->leads->first()->name
            ),
            'Your new application will be visible in MyApps Drafts.'
        );
    }
}
