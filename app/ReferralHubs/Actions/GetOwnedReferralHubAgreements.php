<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions;

use App\Exceptions\UserException;
use App\Models\Application\ReferralHubAgreement;
use App\User;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class GetOwnedReferralHubAgreements
{
    public function __invoke(User $user, int $perPage = 10, int $page = 1, ?string $filter = null): Paginator
    {
        throw_if(
            is_null($user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        abort_unless(
            filled($user->defaultGroup->referralHub),
            Response::HTTP_NOT_FOUND
        );

        Gate::forUser($user)
            ->authorize('view', ReferralHubAgreement::class);

        return $user
            ->defaultGroup
            ->referralHub
            ->agreements()
            ->with('fees')
            ->join('groups', 'groups.id', '=', 'referral_hub_agreements.group_id')
            ->orderBy('groups.name')
            ->when(
                filled($filter),
                fn ($query) => $query->where('groups.name', 'like', "%{$filter}%")
            )
            ->selectRaw('referral_hub_agreements.*')
            ->paginate(
                perPage: $perPage,
                page: $page,
            );
    }
}
