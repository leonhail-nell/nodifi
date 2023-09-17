<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Settings;

use App\Actions\Widget\GenerateEmbedCode;
use App\Data\Applications\LenderData;
use App\Data\Groups\GroupData;
use App\Enums\Widget\Target;
use App\Features\InternalUser;
use App\Http\Controllers\Controller;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Laravel\Pennant\Feature;

class GroupPageController extends Controller
{
    public function __invoke(Group $group)
    {
        $this->authorize('view', $group);

        return Inertia::render('Settings/GroupSettingsPage', [
            'lenders' => LenderData::collection(Lender::where('features', '!=', 0)->get()),
            'group' => GroupData::fromGroup($group),
            'widgetTargets' => collect([
                Target::Submit->value => true,
                Target::Draft->value => true,
                Target::Invite->value => true,
                Target::SubmitInvite->value => Feature::active(InternalUser::class),
            ])->filter()->keys()->toArray(),
            'widgetScript' => App::make(GenerateEmbedCode::class)
                ->__invoke(Auth::user(), $group, tenant()),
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
