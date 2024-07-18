<?php

declare(strict_types=1);

namespace App\Policies;

use App\User;
use Illuminate\Auth\Access\Response;

class ReferralHubPolicy extends BasePolicy
{
    public function viewOwned(User $user): Response
    {
        return $this->canExecuteReferralHubAgreement($user);
    }

    public function toggleAvailability(User $user): Response
    {
        return $this->canExecuteReferralHubAgreement($user);
    }

    public function execute(User $user): Response
    {
        return $this->canExecuteReferralHubAgreement($user);
    }

    public function viewAgreements(User $user): Response
    {
        return $this->canExecuteReferralHubAgreement($user);
    }

    private function canExecuteReferralHubAgreement(User $user): Response
    {
        return $user->canExecuteReferralHubAgreement()
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}
