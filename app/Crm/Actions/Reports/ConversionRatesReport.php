<?php

declare(strict_types=1);

namespace App\Crm\Actions\Reports;

use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ConversionRatesReport
{
    /**
     * @param  Collection<array-key, User>  $brokers
     * @param  Collection<array-key, Group>  $introducerGroups
     * @return array<array{0: string, 1: float}>
     */
    public function __invoke(
        Group $brokerGroup,
        ?Collection $brokers = null,
        ?Collection $introducerGroups = null,
    ): array {
        $allDeals = $this->applicationsThatHaveBeenInStatuses(
            areCurrentlyInStatuses: [ApplicationStatus::closedWon(), ApplicationStatus::closedLost()],
            haveMovedThroughStatuses: [ApplicationStatus::closedWon(), ApplicationStatus::closedLost()],
            brokerGroup: $brokerGroup,
            brokers: $brokers,
            introducerGroups: $introducerGroups,
        );

        $allWonDeals = $this->applicationsThatHaveBeenInStatuses(
            areCurrentlyInStatuses: [ApplicationStatus::closedWon()],
            haveMovedThroughStatuses: [ApplicationStatus::closedWon()],
            brokerGroup: $brokerGroup,
            brokers: $brokers,
            introducerGroups: $introducerGroups,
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
            introducerGroups: $introducerGroups,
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
            introducerGroups: $introducerGroups,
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
            introducerGroups: $introducerGroups,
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
        ?Collection $introducerGroups,
    ): int {
        return DB::table('applications')
            ->where('group_id', $brokerGroup->id)
            ->whereIn('status', $areCurrentlyInStatuses)
            ->when(filled($brokers), fn (Builder $q) => $q
                ->whereIn('owner_user_id', $brokers?->pluck('id'))
            )
            ->when(! is_null($introducerGroups), fn (Builder $q) => $q
                ->leftJoin('users as introducer_users', 'introducer_users.id', '=', 'applications.referred_by_id')
                ->leftJoin('groups as introducer_groups', 'introducer_groups.id', '=', 'introducer_users.default_group_id')
                ->whereIn('introducer_groups.id', $introducerGroups?->pluck('id'))
            )
            // Moved into current status in the last 90 days.
            ->whereExists(fn (Builder $q) => $q
                ->from('application_status_changes')
                ->whereColumn('application_status_changes.application_id', 'applications.id')
                ->whereIn('application_status_changes.into', $areCurrentlyInStatuses)
                ->where('application_status_changes.created_at', '>=', now()->subDays(90))
            )
            // Has moved through the given statuses at some point.
            ->whereExists(fn (Builder $q) => $q
                ->from('application_status_changes')
                ->whereColumn('application_status_changes.application_id', 'applications.id')
                ->whereIn('application_status_changes.into', $haveMovedThroughStatuses)
            )
            ->distinct()
            ->count('applications.id');
    }
}
