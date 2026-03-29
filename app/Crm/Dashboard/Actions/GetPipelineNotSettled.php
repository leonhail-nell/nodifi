<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Actions;

use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

final readonly class GetPipelineNotSettled
{
    /**
     * @param  \Illuminate\Support\Collection<\App\User>  $forUsers
     * @return \Illuminate\Support\Collection<\App\Models\Application\Application>
     */
    public function __invoke(
        Group $inBrokerGroup,
        Collection $forUsers,
        bool $lastMonth = false,
    ): Collection {
        $inMonth = $lastMonth ? Date::now()->subMonthNoOverflow() : Date::now();

        return $inBrokerGroup
            ->applications()
            ->whereNotIn('status', [
                ApplicationStatus::closedWon(),
                ApplicationStatus::closedLost(),
            ])
            ->whereHas('loan', fn (Builder $query) => $query
                ->whereBetween('estimated_settlement', [
                    $inMonth->startOfMonth(),
                    $inMonth->endOfMonth(),
                ])
            )
            ->when(
                $forUsers->isNotEmpty(),
                fn (Builder $query) => $query
                    ->whereIn('owner_user_id', $forUsers->pluck('id'))
            )
            ->with(['owner', 'loan', 'referredBy.defaultGroup'])
            ->get();
    }
}
