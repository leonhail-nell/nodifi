<?php

declare(strict_types=1);

namespace App\Leads\Http\Controllers;

use App\Enums\YesNo;
use App\Events\Application\Created as ApplicationCreated;
use App\Events\Lead\Created as LeadCreated;
use App\Http\Helpers\TenantUserHelpers;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Model;
use App\Nodifi\Enum\RoleName;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\User;
use Glhd\Bits\Snowflake;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Ramsey\Uuid\Uuid;

class UnbounceLeadController
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'group_id' => [
                'required',
                Rule::exists('groups', 'id'),
            ],
            'first_name' => [
                'required',
                'string',
            ],
            'last_name' => [
                'required',
                'string',
            ],
            'email' => [
                'required',
                'email',
            ],
            'phone' => [
                'required',
            ],
            'state' => [
                'string',
                Rule::in(['SA', 'WA', 'NSW', 'VIC', 'NT', 'TAS', 'QLD', 'ACT']),
            ],
            'amount' => [
                'required',
                'numeric',
                'min:0',
            ],
            'business_purposes' => [
                'boolean',
            ],
            'action' => [
                'string',
                Rule::in(['lead', 'invite']),
            ],
        ]);

        $group = Group::find($request->input('group_id'));

        $application = Model::withoutEvents(fn () => Application::forceCreate([
            'id' => Snowflake::make()->id(),
            'guid' => Uuid::uuid4(),
            'owner_user_id' => $group->users->firstWhere(fn ($u) => $u->hasRole(RoleName::GroupAppManager))->id,
            'target' => ApplicationTarget::assister(),
            'group_id' => $group->id,
            'status' => ApplicationStatus::draft(),
            'stage' => ApplicationStage::new(),
        ]));

        $application->lead()->create(array_filter([
            'person_1_first_name' => $request->input('first_name'),
            'person_1_last_name' => $request->input('last_name'),
            'person_1_mobile' => $request->input('phone'),
            'person_1_email' => $request->input('email'),
            'person_1_address_1_state' => $request->input('state'),
            'person_1_address_1_postcode' => match ((string) $request->input('state')) {
                'SA' => '5000',
                'WA' => '6000',
                'VIC' => '3000',
                'TAS' => '7000',
                'NSW' => '2000',
                'QLD' => '4000',
                'NT' => '0800',
                'ACT' => '2600',
                default => null
            },
            'loan_type' => LoanType::assetFinance(),
            'application_type' => ApplicationType::consumerIndividual(),
            'form' => Form::unbounce(),
            'purchase_1_purchase_price' => $request->input('amount'),
            'finance_for_business_purposes' => YesNo::fromBooleanValue($request->input('business_purposes') ?? false),
        ]));

        event(new ApplicationCreated($application));
        event(new LeadCreated($application->lead));

        if ($request->input('action') == 'invite') {
            $application->lead->update(['should_expand' => true]);

            $user = User::firstOrCreate([
                'email' => $request->input('email'),
                'active' => 1,
            ], [
                'username' => $username = TenantUserHelpers::createUsername(
                    $request->input('first_name'),
                    $request->input('last_name')
                ),
                'id' => Str::of($username)->afterLast('.')->toString(),
            ]);

            $token = Password::createToken($user);

            $baseUrl = getNodifiCloudUrl("{$application->group->slug}/applications/invite-landing");

            return redirect()->away(getTokenisedUrl("{$baseUrl}?app={$application->guid}", $token));
        }

        return response([], Response::HTTP_CREATED);
    }
}
