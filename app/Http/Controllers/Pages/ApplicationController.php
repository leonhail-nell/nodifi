<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Actions\Applications\GetSubmissions;
use App\Actions\Applications\GetTotalSubmissions;
use App\Actions\Applications\ListApplications;
use App\Actions\Users\GetAccessibleUsers;
use App\Data\Applications\ApplicationData;
use App\Data\Applications\AssetData;
use App\Data\Applications\ExpenseData;
use App\Data\Applications\IncomeData;
use App\Data\Applications\LiabilityData;
use App\Data\Applications\OccupancyData;
use App\Data\Applications\PersonData;
use App\Enums\Applications\ApplicationList;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\Applications\ListArchivedRequest;
use App\Http\Requests\Pages\Applications\ListDraftsRequest;
use App\Http\Requests\Pages\Applications\ListLostRequest;
use App\Http\Requests\Pages\Applications\ListSettledRequest;
use App\Http\Requests\Pages\Applications\ListSubmissionsRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ApplicationController extends Controller
{
    public function show(Request $request, Application $application)
    {
        return Inertia::render('Applications/ApplicationPage', [
            'nodifiCloudAccessToken' => $request->user()->createToken('embed')->accessToken,
            'guid' => $application->guid,
        ]);
    }

    public function submissions(
        ListSubmissionsRequest $request,
        GetSubmissions $getSubmissions,
        GetTotalSubmissions $getTotalSubmissions,
        GetAccessibleUsers $getAccessibleUsers
    ) {
        return Inertia::render('Applications/ListSubmissionsPage', [
            'reviewApplications' => fn () => $getSubmissions($request, ApplicationStatus::review(), $request->integer('review', 10)),
            'submittedApplications' => fn () => $getSubmissions($request, ApplicationStatus::submitted(), $request->integer('submitted', 10)),
            'approvedApplications' => fn () => $getSubmissions($request, ApplicationStatus::approved(), $request->integer('approved', 10)),
            'committedApplications' => fn () => $getSubmissions($request, ApplicationStatus::committed(), $request->integer('committed', 10)),
            'totalReviewApplications' => fn () => $getTotalSubmissions($request, ApplicationStatus::review()),
            'totalSubmittedApplications' => fn () => $getTotalSubmissions($request, ApplicationStatus::submitted()),
            'totalApprovedApplications' => fn () => $getTotalSubmissions($request, ApplicationStatus::approved()),
            'totalCommittedApplications' => fn () => $getTotalSubmissions($request, ApplicationStatus::committed()),
            'users' => fn () => $getAccessibleUsers(Auth::user()),
        ]);
    }

    public function drafts(
        ListDraftsRequest $request,
        ListApplications $listApplications,
        GetAccessibleUsers $getAccessibleUsers
    ) {
        return Inertia::render('Applications/ListDraftsPage', [
            'applications' => fn () => $listApplications($request, ApplicationList::drafts),
            'users' => fn () => $getAccessibleUsers(Auth::user()),
        ]);
    }

    public function settled(
        ListSettledRequest $request,
        ListApplications $listApplications,
        GetAccessibleUsers $getAccessibleUsers
    ) {
        return Inertia::render('Applications/ListSettledPage', [
            'applications' => fn () => $listApplications($request, ApplicationList::settled),
            'users' => fn () => $getAccessibleUsers(Auth::user()),
        ]);
    }

    public function lost(
        ListLostRequest $request,
        ListApplications $listApplications,
        GetAccessibleUsers $getAccessibleUsers
    ) {
        return Inertia::render('Applications/ListLostPage', [
            'applications' => fn () => $listApplications($request, ApplicationList::lost),
            'users' => fn () => $getAccessibleUsers(Auth::user()),
        ]);
    }

    public function archived(
        ListArchivedRequest $request,
        ListApplications $listApplications,
        GetAccessibleUsers $getAccessibleUsers
    ) {
        return Inertia::render('Applications/ListArchivedPage', [
            'applications' => fn () => $listApplications($request, ApplicationList::archived),
            'users' => fn () => $getAccessibleUsers(Auth::user()),
        ]);
    }

    public function people(Application $application)
    {
        $application->load([
            'people.kind',
            'people.parentParts.kind',
            'people.incomes.kind',
            'people.occupancies.address',
        ]);

        return Inertia::render('Applications/PeoplePage', [
            'people' => $application->people->map(function ($person) {
                return collect(PersonData::from($person))
                    ->put('incomes', IncomeData::collection($person->incomes))
                    ->put('occupancies', OccupancyData::collection($person->occupancies))
                    ->all();
            }),
            'application' => ApplicationData::from($application),
        ]);
    }

    public function assets(Application $application)
    {
        $application->load([
            'people.kind',
            'people.parentParts.kind',
            'people.assets.kind',
            'people.liabilities.kind',
            'people.liabilities.expenses',
            'people.expenses.kind',
            'assets.kind',
            'liabilities.kind',
            'expenses.kind',
        ]);

        return Inertia::render('Applications/AssetsPage', [
            'people' => $application->people->map(function ($person) {
                return collect(PersonData::from($person))
                    ->put('assets', AssetData::collection($person->assets))
                    ->put('liabilities', LiabilityData::collection($person->liabilities))
                    ->put('expenses', ExpenseData::collection($person->expenses))
                    ->all();
            }),
            'application' => collect(ApplicationData::from($application))
                ->put('assets', AssetData::collection($application->assets))
                ->put('liabilities', LiabilityData::collection($application->liabilities))
                ->put('expenses', ExpenseData::collection($application->expenses))
                ->all(),
        ]);
    }
}
