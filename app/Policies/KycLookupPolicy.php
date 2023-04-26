<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Application\ConnectorType;
use App\Models\Application\KycLookup;
use App\Nodifi\Enum\RoleName;
use App\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Database\Eloquent\Builder;

class KycLookupPolicy
{
    use HandlesAuthorization;

    public function before(User $user, string $ability): bool|null
    {
        if ($user->hasRole(RoleName::Admin)) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view any models.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\KycLookup  $kycLookup
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, KycLookup $kycLookup)
    {
        return $kycLookup->user_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user
            ->ownedConnectors()
            ->active()
            ->whereHas('type', fn (Builder $query) => $query->where('slug', ConnectorType::SIMPLE_KYC))
            ->exists();
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\KycLookup  $kycLookup
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, KycLookup $kycLookup)
    {
        return $kycLookup->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\KycLookup  $kycLookup
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, KycLookup $kycLookup)
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\KycLookup  $kycLookup
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, KycLookup $kycLookup)
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\KycLookup  $kycLookup
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, KycLookup $kycLookup)
    {
        return false;
    }
}
