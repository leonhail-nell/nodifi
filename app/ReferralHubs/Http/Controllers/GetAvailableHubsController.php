<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Enums\AuState;
use App\Enums\ReferralHubs\ReferralLoanType;
use App\Enums\RequestHeader;
use App\Exceptions\UserException;
use App\Http\Controllers\Controller;
use App\ReferralHubs\Actions\GetReferralHubs;
use App\ReferralHubs\Http\Requests\GetAvailableReferralHubsRequest;
use App\ReferralHubs\Http\Responses\GetHubsResponse;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\HeaderParameter;

#[Group('Asset Finance Exchange API')]
final class GetAvailableHubsController extends Controller
{
    #[
        HeaderParameter(
            name: RequestHeader::NodifiGroupId->value,
            description: 'The Nodifi group the application will be assigned to.',
            required: true,
            type: 'integer',
            example: 1032149329925259264
        ),
        HeaderParameter(
            name: RequestHeader::NodifiUserId->value,
            description: 'The Nodifi user the application will be assigned to.',
            required: true,
            type: 'integer',
            example: 1032149333775630336
        ),
    ]
    public function __invoke(
        GetAvailableReferralHubsRequest $request,
        GetReferralHubs $getReferralHubs,
    ) {
        $user = $request->referrer();

        throw_unless(
            filled($user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        return GetHubsResponse::collection(
            $getReferralHubs(
                user: $user,
                loanType: $request->enum('loan_type', ReferralLoanType::class)?->toReferralHubLoanType(),
                state: AuState::tryFromNull($request->input('state')),
                hasAgreement: true,
            )->items()
        );
    }
}
