<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Actions;

use App\Crm\Dashboard\Data\Responses\PipelineIntroducerExpandedDealData;
use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

final readonly class GetPipelineSettlementsIntroducerExpanded
{
    /**
     * @param  \Illuminate\Support\Collection<\App\Models\Application\Group>  $introducerGroups
     * @return \Illuminate\Support\Collection<\App\Crm\Dashboard\Data\Responses\PipelineIntroducerExpandedDealData>
     */
    public function __invoke(
        Group $inBrokerGroup,
        ?IntroducerFilterType $filterType,
        Collection $introducerGroups,
        bool $lastMonth = false,
    ): Collection {
        return match ($filterType) {
            IntroducerFilterType::Both => $this->settledApplications($inBrokerGroup, $introducerGroups, $lastMonth, isAfx: false)
                ->concat($this->settledApplications($inBrokerGroup, $introducerGroups, $lastMonth, isAfx: true)),
            IntroducerFilterType::Afx => $this->settledApplications($inBrokerGroup, $introducerGroups, $lastMonth, isAfx: true),
            IntroducerFilterType::PrivateIntroducer => $this->settledApplications($inBrokerGroup, $introducerGroups, $lastMonth, isAfx: false),
            null => collect(),
        };
    }

    private function settledApplications(
        Group $inBrokerGroup,
        Collection $introducerGroups,
        bool $lastMonth,
        bool $isAfx,
    ): Collection {
        $inMonth = $lastMonth ? Date::now()->subMonthNoOverflow() : Date::now();

        return $inBrokerGroup
            ->applications()
            ->with(['loan.actualLender', 'referredBy.defaultGroup', 'owner'])
            ->whereNotNull('applications.referred_by_id')
            ->when($isAfx, fn (Builder $query) => $query->whereNotNull('applications.referred_to_id'))
            ->when(! $isAfx, fn (Builder $query) => $query->whereNull('applications.referred_to_id'))
            ->whereHas('referredBy', fn (Builder $query) => $query->whereIn('default_group_id', $introducerGroups->pluck('id')->toArray()))
            ->where('applications.status', ApplicationStatus::closedWon())
            ->whereBetween('applications.settlement_date', [
                $inMonth->startOfMonth(),
                $inMonth->endOfMonth(),
            ])
            ->get()
            ->map(fn (Application $application) => PipelineIntroducerExpandedDealData::fromApplication($application, isAfx: $isAfx));
    }
}
