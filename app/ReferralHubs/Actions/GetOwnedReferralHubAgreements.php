<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions;

use App\Exceptions\UserException;
use App\Models\Application\ReferralHub;
use App\User;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;

class GetOwnedReferralHubAgreements
{
    public function __invoke(User $user, int $perPage = 10, int $page = 1): Paginator
    {
        Gate::forUser($user)
            ->authorize('view-agreements', ReferralHub::class);

        throw_if(
            is_null($user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        return $user
            ->defaultGroup
            ->referralHub
            ->agreements()
            ->with('fees')
            ->join('groups', 'groups.id', '=', 'referral_hub_agreements.group_id')
            ->orderBy('groups.name')
            ->selectRaw('referral_hub_agreements.*')
            ->paginate(
                perPage: $perPage,
                page: $page,
            );
    }
}
