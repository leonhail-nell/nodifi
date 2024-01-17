<?php

namespace App\Policies;

use App\User;
use Illuminate\Auth\Access\HandlesAuthorization;

abstract class BasePolicy
{
    use HandlesAuthorization;

    public const SUPERUSERS = [
        'michael.dyrynda@nodifi.com.au',
        'michael.dyrynda@lmg.broker',
        'sam.greenwood@nodifi.com.au',
        'sam.greenwood@lmg.broker',
        'admin.developer@nodifi.com.au',
        'admin.developer@lmg.broker',
        'dave.longbottom@nodifi.com.au',
        'dave.longbottom@lmg.broker',
        'developer@nodifi.com.au',
        'developer@lmg.broker',
    ];

    /**
     * Create a new policy instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    public function viewAny(User $user): bool
    {
        return in_array($user->email, self::SUPERUSERS);
    }

    public function view(User $user): bool
    {
        return in_array($user->email, self::SUPERUSERS);
    }

    public function create(User $user): bool
    {
        return in_array($user->email, self::SUPERUSERS);
    }

    public function update(User $user): bool
    {
        return in_array($user->email, self::SUPERUSERS);
    }

    public function delete(User $user): bool
    {
        return in_array($user->email, self::SUPERUSERS);
    }

    public function restore(User $user): bool
    {
        return in_array($user->email, self::SUPERUSERS);
    }

    public function forceDelete(User $user): bool
    {
        return in_array($user->email, self::SUPERUSERS);
    }
}
