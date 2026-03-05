<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Actions;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use InvalidArgumentException;

final readonly class PipelineSettlements
{
    /**
     * @param  \Illuminate\Support\Collection<\App\User>  $forUsers
     * @return \Illuminate\Support\Collection<\App\Models\Application\Application>
     */
    public function __invoke(
        Collection $forUsers,
        bool $lastMonth = false,
    ): Collection {
        throw_if(
            $forUsers
                ->pluck('default_group_id')
                ->filter()
                ->unique()
                ->values()
                ->count() !== 1,
            new InvalidArgumentException('All users must have the same default group.')
        );

        /** @var \App\Models\Application\Group $inBrokerGroup */
        $inBrokerGroup = $forUsers->firstOrFail()->defaultGroupOrFail();

        $inMonth = $lastMonth ? Date::now()->subMonth() : Date::now();

        return $inBrokerGroup
            ->applications()
            ->settled()
            ->whereBetween('settlement_date', [
                $inMonth->startOfMonth()->startOfDay(),
                $inMonth->endOfMonth()->endOfDay(),
            ])
            ->whereIn('owner_user_id', $forUsers->pluck('id'))
            ->with(['owner', 'loan.actualLender', 'referredBy.defaultGroup'])
            ->get();
    }
}
