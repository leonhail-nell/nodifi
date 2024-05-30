<?php

declare(strict_types=1);

namespace App\Policies;

use App\User;
use Illuminate\Auth\Access\Response;

class ReferralHubPolicy extends BasePolicy
{
    public function viewOwned(User $user): Response
    {
        return $this->isPrincipalInGroup($user);
    }

    public function toggleAvailability(User $user): Response
    {
        return $this->isPrincipalInGroup($user);
    }

    public function execute(User $user): Response
    {
        return $this->isPrincipalInGroup($user);
    }

    public function viewAgreements(User $user): Response
    {
        return $this->isPrincipalInGroup($user);
    }

    private function isPrincipalInGroup(User $user): Response
    {
        return $user->isPrincipalInGroup()
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}
