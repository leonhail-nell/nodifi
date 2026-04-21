<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Actions;

use App\Crm\Dashboard\Data\Responses\PipelineIntroducerExpandedDealData;
use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Enum\RoleName;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\ReferralHubs\Actions\BulkResolveReferralHubAgreementsForApplications;
use App\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

final readonly class GetPipelineNotSettledIntroducerExpanded
{
    public function __construct(
        private BulkResolveReferralHubAgreementsForApplications $resolveAgreements,
    ) {}

    /**
     * @param  Collection<Group>  $introducerGroups
     * @return Collection<PipelineIntroducerExpandedDealData>
     */
    public function __invoke(
        Group $inBrokerGroup,
        IntroducerFilterType $filterType,
        Collection $introducerGroups,
        bool $lastMonth = false,
        ?User $user = null,
    ): Collection {
        return match ($filterType) {
            IntroducerFilterType::Both => $this->notSettledApplications($inBrokerGroup, $introducerGroups, $lastMonth, isAfx: false, user: $user)
                ->concat($this->notSettledApplications($inBrokerGroup, $introducerGroups, $lastMonth, isAfx: true, user: $user)),
            IntroducerFilterType::Afx => $this->notSettledApplications($inBrokerGroup, $introducerGroups, $lastMonth, isAfx: true, user: $user),
            IntroducerFilterType::PrivateIntroducer => $this->notSettledApplications($inBrokerGroup, $introducerGroups, $lastMonth, isAfx: false, user: $user),
        };
    }

    private function notSettledApplications(
        Group $inBrokerGroup,
        Collection $introducerGroups,
        bool $lastMonth,
        bool $isAfx,
        ?User $user = null,
    ): Collection {
        $inMonth = $lastMonth ? Date::now()->subMonthNoOverflow() : Date::now();

        $applications = $inBrokerGroup
            ->applications()
            ->with(['loan.actualLender', 'referredBy.defaultGroup', 'referredTo', 'owner'])
            ->whereNotNull('applications.referred_by_id')
            ->when($isAfx, fn (Builder $query) => $query->whereNotNull('applications.referred_to_id'))
            ->when(! $isAfx, fn (Builder $query) => $query->whereNull('applications.referred_to_id'))
            ->whereHas('referredBy', fn (Builder $query) => $query->whereIn('default_group_id', $introducerGroups->pluck('id')->toArray()))
            ->when(
                filled($user) && ! $user->hasRole([RoleName::Admin, RoleName::TenantAppManager, RoleName::GroupAppManager]),
                fn (Builder $query) => $query->where('applications.owner_user_id', $user?->id)
            )
            ->whereNotIn('applications.status', [
                ApplicationStatus::closedWon(),
                ApplicationStatus::closedLost(),
            ])
            ->whereHas('loan', fn (Builder $query) => $query->whereBetween('estimated_settlement', [
                $inMonth->startOfMonth(),
                $inMonth->endOfMonth(),
            ]))
            ->get();

        $agreements = $isAfx ? $this->resolveAgreements->__invoke($applications) : null;

        return $applications->map(fn (Application $application) => PipelineIntroducerExpandedDealData::fromApplication(
            application: $application,
            isAfx: $isAfx,
            agreement: $agreements?->get($application->id),
        ));
    }
}
