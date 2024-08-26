<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions\Agreement;

use App\Exceptions\UserException;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\User;

class GetReferralHubAgreement
{
    public function __invoke(User $user, ReferralHub $referralHub): ?ReferralHubAgreement
    {
        throw_if(
            is_null($user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        return ReferralHubAgreement::with('fees')
            ->forHubAndGroup($referralHub, $user->defaultGroup)
            ->latest()
            ->first();
    }
}
