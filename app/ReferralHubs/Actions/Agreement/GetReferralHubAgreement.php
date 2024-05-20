<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions\Agreement;

use App\Exceptions\UserException;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubsAgreements;
use App\User;

class GetReferralHubAgreement
{
    public function __invoke(User $user, ReferralHub $referralHub): ?ReferralHubsAgreements
    {
        throw_if(
            is_null($user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        return ReferralHubsAgreements::forHubAndGroup($referralHub, $user->defaultGroup)->first();
    }
}
