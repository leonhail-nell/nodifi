<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Actions\Applications\GetSubmissions;
use App\Actions\Applications\GetTotalSubmissions;
use App\Actions\Applications\ListApplications;
use App\Actions\Users\GetAccessibleUsers;
use App\Data\Applications\ApplicationData;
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
            'people' => PersonData::collection($application->people),
            'application' => ApplicationData::from($application),
        ]);
    }
}
