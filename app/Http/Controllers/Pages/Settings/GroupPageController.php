<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Settings;

use App\Actions\Widget\GenerateEmbedCode;
use App\Data\Groups\GroupData;
use App\Data\LenderData;
use App\Data\UserData;
use App\Enums\Widget\Target;
use App\Features\InternalUser;
use App\Http\Controllers\Controller;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Laravel\Pennant\Feature;

class GroupPageController extends Controller
{
    public function __invoke(Group $group)
    {
        $this->authorize('update', $group);

        return Inertia::render('Settings/GroupSettingsPage', [
            'lenders' => LenderData::collection(Lender::where('features', '!=', 0)->get()),
            'group' => GroupData::fromGroup($group),
            'users' => UserData::collection($group->users),
            'owner' => ($owner = User::find(request('owner'))) ? UserData::from($owner) : null,
            'widgetTargets' => collect([
                Target::Submit->value => true,
                Target::Draft->value => true,
                Target::Invite->value => true,
                Target::SubmitInvite->value => Feature::active(InternalUser::class),
            ])->filter()->keys()->toArray(),
            'widgetScript' => $owner ? App::make(GenerateEmbedCode::class)
                ->__invoke($owner, $group, tenant()) : '',
        ]);
    }

    public function index()
    {
        return redirect(route('inertia.settings.group', $this->getInitialGroupId()));
    }

    private function getInitialGroupId()
    {
        if (is_null(Auth::user()->default_group_id)) {
            return Auth::user()->groups->first()?->id ?? abort(Response::HTTP_NOT_FOUND);
        }

        return Auth::user()->default_group_id;
    }
}
