<?php

declare(strict_types=1);

namespace App\Policies;

use App\User;

class ReferralHubAgreementPolicy extends BasePolicy
{
    public function view(User $user): bool
    {
        return $user->canExecuteReferralHubAgreement();
    }
}
