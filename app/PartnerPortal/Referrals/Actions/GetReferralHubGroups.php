<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Actions;

use App\User;
use Illuminate\Support\Collection;

class GetReferralHubGroups
{
    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Models\Application\Group>
     */
    public function __invoke(
        User $user,
    ): Collection {
        $referralAgreementsGroups = $user
            ->defaultGroup
            ->referralHub
            ->agreements()
            ->active()->get()
            ->map->group;

        return $referralAgreementsGroups;
    }
}
