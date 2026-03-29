<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions;

use App\Enums\AuState;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Exceptions\UserException;
use App\Models\Application\ReferralHub;
use App\User;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;

class GetReferralHubs
{
    public function __invoke(
        User $user,
        ?ReferralHubLoanType $loanType = null,
        ?AuState $state = null,
        bool $hasAgreement = false,
        /** @var \App\Enums\ReferralHubs\ReferralHubLoanType[]|null */
        ?array $loanTypes = null,
        ?string $name = null,
        ?bool $supportsCoPilot = null,
    ): Paginator {
        throw_if(
            is_null($user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        if ($supportsCoPilot === true) {
            return ReferralHub::orderBy('name')
                ->acceptingReferrals()
                ->supportsCoPilot()
                ->openForNewAgreements()
                ->paginate();
        }

        return ReferralHub::orderBy('priority', 'desc')
            ->orderBy('name')
            // By default, only show referral hubs that are open to receiving referrals
            ->acceptingReferrals()
            // An explicit state filter always applies regardless of agreement status
            ->when($state, fn (Builder $query) => $query->whereJsonContains('states', $state))
            ->when($hasAgreement,
                // When filtering by existing agreements, show all active agreement hubs
                callback: fn (Builder $query) => $query->withActiveAgreementForGroup($user->defaultGroup),
                // When browsing the marketplace, show hubs that are open for new agreements and match the
                // group's operating states, OR hubs that already have an active agreement with the group
                default: fn (Builder $query) => $query->where(function (Builder $query) use ($user) {
                    $query->openForNewAgreements()
                        ->inOperatingStates($user->defaultGroup)
                        ->orWhere(fn (Builder $query) => $query->withActiveAgreementForGroup($user->defaultGroup));
                })
            )
            // Only show referral hubs that are in your "strategic partner group" for example MoneyQuest brokers
            // should only see the MoneyQuest referral hub.
            ->when($user->defaultGroup->enterprise_id,
                fn (Builder $query) => $query->forEnterpriseId($user->defaultGroup),
                fn (Builder $query) => $query->where('only_enterprise_accessible', false)
            )
            ->when($loanType, fn (Builder $query) => $query->whereJsonContains('loan_types', $loanType))
            ->when($loanTypes, fn (Builder $query) => $query->whereJsonContains('loan_types', $loanTypes))
            ->when($name, fn (Builder $query) => $query->where('name', 'like', '%'.$name.'%'))
            ->when(filled($supportsCoPilot), fn (Builder $query) => $query->where('supports_co_pilot', $supportsCoPilot))
            ->paginate();
    }
}
