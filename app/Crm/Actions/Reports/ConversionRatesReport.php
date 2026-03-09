<?php

declare(strict_types=1);

namespace App\Crm\Actions\Reports;

use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ConversionRatesReport
{
    /**
     * @return array<array{0: string, 1: float}>
     */
    public function __invoke(
        Group $brokerGroup,
        ?Collection $brokers = null,
    ): array {
        $allDeals = $this->applicationsThatHaveBeenInStatuses(
            areCurrentlyInStatuses: [ApplicationStatus::closedWon(), ApplicationStatus::closedLost()],
            haveMovedThroughStatuses: [ApplicationStatus::closedWon(), ApplicationStatus::closedLost()],
            brokerGroup: $brokerGroup,
            brokers: $brokers,
        );

        $allWonDeals = $this->applicationsThatHaveBeenInStatuses(
            areCurrentlyInStatuses: [ApplicationStatus::closedWon()],
            haveMovedThroughStatuses: [ApplicationStatus::closedWon()],
            brokerGroup: $brokerGroup,
            brokers: $brokers,
        );

        $allReviewedDeals = $this->applicationsThatHaveBeenInStatuses(
            areCurrentlyInStatuses: [ApplicationStatus::closedWon(), ApplicationStatus::closedLost()],
            haveMovedThroughStatuses: [
                // Any status that comes after "review" has been reviewed.
                ApplicationStatus::review(),
                ApplicationStatus::submitted(),
                ApplicationStatus::approved(),
                ApplicationStatus::committed(),
                ApplicationStatus::closedWon(),
            ],
            brokerGroup: $brokerGroup,
            brokers: $brokers,
        );

        $allSubmittedDeals = $this->applicationsThatHaveBeenInStatuses(
            areCurrentlyInStatuses: [ApplicationStatus::closedWon(), ApplicationStatus::closedLost()],
            haveMovedThroughStatuses: [
                // Any status that comes after "submitted" has been submitted.
                ApplicationStatus::submitted(),
                ApplicationStatus::approved(),
                ApplicationStatus::committed(),
                ApplicationStatus::closedWon(),
            ],
            brokerGroup: $brokerGroup,
            brokers: $brokers,
        );

        $allApprovedDeals = $this->applicationsThatHaveBeenInStatuses(
            areCurrentlyInStatuses: [ApplicationStatus::closedWon(), ApplicationStatus::closedLost()],
            haveMovedThroughStatuses: [
                // Any status that comes after "approved" has been approved.
                ApplicationStatus::approved(),
                ApplicationStatus::committed(),
                ApplicationStatus::closedWon(),
            ],
            brokerGroup: $brokerGroup,
            brokers: $brokers,
        );

        return [
            ['New to Settled', (float) $allWonDeals / max($allDeals, 1)],
            ['New to Review', (float) $allReviewedDeals / max($allDeals, 1)],
            ['Review to Submitted', (float) $allSubmittedDeals / max($allReviewedDeals, 1)],
            ['Approved to Settled', (float) $allWonDeals / max($allApprovedDeals, 1)],
        ];
    }

    private function applicationsThatHaveBeenInStatuses(
        array $areCurrentlyInStatuses,
        array $haveMovedThroughStatuses,
        Group $brokerGroup,
        ?Collection $brokers,
    ): int {
        return DB::query()->fromSub(
            query: DB::table('applications')
                // Filters.
                ->where('group_id', $brokerGroup->id)
                ->whereIn('status', $areCurrentlyInStatuses)
                ->when(filled($brokers), fn ($q) => $q->whereIn('owner_user_id', $brokers?->pluck('id')))

                // Moved into their current status in the last 90 days.
                ->join('activity_log', 'activity_log.subject_id', '=', 'applications.id')
                ->where('activity_log.event', 'updated')
                ->where('activity_log.created_at', '>=', now()->subDays(90))
                ->whereRaw("json_unquote(json_extract(`activity_log`.`properties`, '$.attributes.status')) in ('".implode("','", $areCurrentlyInStatuses)."')")

                // Has moved through the given statuses.
                ->whereExists(fn (Builder $query) => $query
                    ->select('a2.id')
                    ->from('applications', 'a2')
                    ->join('activity_log', 'activity_log.subject_id', '=', 'a2.id')
                    ->where('activity_log.event', 'updated')
                    ->whereRaw("json_unquote(json_extract(`activity_log`.`properties`, '$.attributes.status')) in ('".implode("','", $haveMovedThroughStatuses)."')")
                    ->whereRaw('applications.id = a2.id')
                )

                // Group.
                ->select('applications.id')
                ->groupBy('applications.id'),
            as: 'aggregate'
        )->count();
    }
}
