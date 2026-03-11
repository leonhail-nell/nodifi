<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions;

use App\Enums\AuState;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Exceptions\UserException;
use App\Models\Application\Group;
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
                ->supportsCoPilot()
                ->openForNewAgreements()
                ->paginate();
        }

        return ReferralHub::orderBy('priority', 'desc')
            ->orderBy('name')
            // By default, only show referral hubs that are open to receiving referrals
            ->acceptingReferrals()
            // Only show referral hubs that are open for new agreements when browsing the marketplace
            ->when(! $hasAgreement, fn (Builder $query) => $query->openForNewAgreementsOrHasActiveAgreement($user->defaultGroup))
            // Only show referral hubs that are in your "strategic partner group" for example MoneyQuest brokers
            // should only see the MoneyQuest referral hub.
            ->when($user->defaultGroup->enterprise_id,
                fn (Builder $query) => $query->forEnterpriseId($user->defaultGroup),
                fn (Builder $query) => $query->where('only_enterprise_accessible', false)
            )
            ->when($loanType, fn (Builder $query) => $query->whereJsonContains('loan_types', $loanType))
            ->when($state,
                fn (Builder $query) => $query->whereJsonContains('states', $state),
                fn (Builder $query) => $query->where(function (Builder $query) use ($user) {
                    $user->defaultGroup->operatingStates()->each(
                        fn (AuState $state) => $query->orWhereJsonContains('states', $state)
                    );
                })
            )
            ->when($hasAgreement, fn (Builder $query) => $query->withActiveAgreementForGroup($user->defaultGroup))
            ->when($loanTypes, fn (Builder $query) => $query->whereJsonContains('loan_types', $loanTypes))
            ->when($name, fn (Builder $query) => $query->where('name', 'like', '%'.$name.'%'))
            ->when(filled($supportsCoPilot), fn (Builder $query) => $query->where('supports_co_pilot', $supportsCoPilot))
            ->paginate();
    }
}
