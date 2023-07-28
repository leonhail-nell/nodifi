<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Settings;

use App\Actions\Widget\GenerateEmbedCode;
use App\Data\Applications\LenderData;
use App\Data\Groups\GroupData;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class GroupPageController
{
    public function __invoke(Group $group)
    {
        abort_unless(
            Auth::user()->groups()->where('id', $group->id)->exists(),
            Response::HTTP_FORBIDDEN
        );

        return Inertia::render('Settings/GroupSettingsPage', [
            'lenders' => LenderData::collection(Lender::where('features', '!=', 0)->get()),
            'accessibleGroups' => GroupData::collection(Auth::user()->groups),
            'group' => [
                'groupData' => GroupData::fromGroup($group),
                'widgetScript' => App::make(GenerateEmbedCode::class)
                    ->__invoke(Auth::user(), $group, tenant()),
            ],
        ]);
    }

    public function index()
    {
        return redirect(route('inertia.settings.group', $this->getInitialGroupId()));
    }

    private function getInitialGroupId()
    {
        if (is_null(Auth::user()->default_group)) {
            return Auth::user()->groups->first()?->id ?? abort(Response::HTTP_FORBIDDEN);
        }

        return Auth::user()->default_group;
    }
}
