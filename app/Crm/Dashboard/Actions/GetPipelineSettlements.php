<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Actions;

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

final readonly class GetPipelineSettlements
{
    /**
     * @param  Collection<User>  $forUsers
     * @return Collection<Application>
     */
    public function __invoke(
        Group $inBrokerGroup,
        Collection $forUsers,
        bool $lastMonth = false,
    ): Collection {
        $inMonth = $lastMonth ? Date::now()->subMonthNoOverflow() : Date::now();

        return $inBrokerGroup
            ->applications()
            ->settled()
            ->whereBetween('settlement_date', [
                $inMonth->startOfMonth(),
                $inMonth->endOfMonth(),
            ])
            ->when(
                $forUsers->isNotEmpty(),
                fn (Builder $query) => $query
                    ->whereIn('applications.owner_user_id', $forUsers->pluck('id'))
            )
            ->with(['owner', 'loan.actualLender', 'referredBy.defaultGroup'])
            ->get();
    }
}
