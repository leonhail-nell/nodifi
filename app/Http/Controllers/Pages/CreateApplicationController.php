<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Actions\Applications\CreateApplicationTemplate;
use App\Data\Applications\ApplicationData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\Applications\CreateApplicationTemplateRequest;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\QuoteSetting;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

class CreateApplicationController extends Controller
{
    public function create(Request $request)
    {
        return Inertia::render('Applications/CreateApplicationPage', [
            'application' => fn () => Session::get('application') ? ApplicationData::fromApplication(Session::get('application')) : false,
            'nodifiCloudAccessToken' => $request->user()->createToken('embed')->accessToken,
        ]);
    }

    public function store(CreateApplicationTemplateRequest $request, CreateApplicationTemplate $createApplicationTemplate)
    {
        $this->authorize('create', [
            Application::class,
            User::find($request->owner_user_id),
            Group::find($request->group_id),
        ]);

        $application = $createApplicationTemplate($request);

        return to_route('inertia.applications.create')->with('application', $application);
    }

    public function convertQuoteSetting(QuoteSetting $quoteSetting)
    {
        return Inertia::render('Applications/ConvertApplicationPage', [
            'nodifiCloudAccessToken' => Auth::user()->createToken('embed')->accessToken,
            'quoteSettingId' => $quoteSetting->id,
        ]);
    }
}
