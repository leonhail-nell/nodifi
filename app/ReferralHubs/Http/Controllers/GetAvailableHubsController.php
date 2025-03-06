<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Enums\AuState;
use App\Enums\ReferralHubs\ReferralLoanType;
use App\Exceptions\UserException;
use App\Http\Controllers\Controller;
use App\ReferralHubs\Actions\GetReferralHubs;
use App\ReferralHubs\Http\Requests\GetAvailableReferralHubsRequest;
use App\ReferralHubs\Http\Responses\GetHubsResponse;
use Dedoc\Scramble\Attributes\Group;

#[Group('Asset Finance Exchange API')]
final class GetAvailableHubsController extends Controller
{
    public function __invoke(
        GetAvailableReferralHubsRequest $request,
        GetReferralHubs $getReferralHubs,
    ) {
        $user = $request->authenticatedUser();

        throw_unless(
            filled($user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        return collect(
            $getReferralHubs(
                user: $user,
                loanType: $request->enum('loan_type', ReferralLoanType::class)?->toReferralHubLoanType(),
                state: AuState::tryFromNull($request->input('state')),
                hasAgreement: true,
            )->items()
        )->map(GetHubsResponse::make(...))
            ->values();
    }
}
