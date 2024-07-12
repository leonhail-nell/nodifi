<?php

declare(strict_types=1);

namespace App\Policies;

use App\User;
use Illuminate\Auth\Access\Response;

class PlatformPolicy extends BasePolicy
{
    public function accessAfx(User $user): Response
    {
        return $user->isAfxUser()
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function accessNodifi(User $user): Response
    {
        return ! $user->isAfxUser()
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}
