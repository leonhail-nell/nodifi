<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Exceptions\UserException;
use App\Models\Application\Group;
use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Data\ReferralHubOwnedAgreementData;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use RuntimeException;

final class GetLatestAgreementForGroupController
{
    public function __invoke(
        Request $request,
        Group $group,
    ): ReferralHubOwnedAgreementData {
        $user = $request->authenticatedUser();

        Gate::forUser($user)
            ->authorize('view', ReferralHubAgreement::class);

        throw_unless(
            filled($user->defaultGroup),
            UserException::hasNoDefaultGroup($user),
        );

        throw_unless(
            filled($user->defaultGroup->referralHub),
            new RuntimeException('No referral hub found.')
        );

        $agreement = $user
            ->defaultGroup
            ->referralHub
            ->agreements()
            ->where('group_id', $group->id)
            ->latest('created_at')
            ->first();

        abort_unless(
            filled($agreement),
            Response::HTTP_NOT_FOUND
        );

        return ReferralHubOwnedAgreementData::fromReferralHubAgreement(
            agreement: $agreement
        );
    }
}
