<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\Crm\SyncIntroducerFromSalesforceAccount;
use App\Data\Crm\SyncIntroducerStats;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

final class SyncIntroducerFromSalesforce extends Command
{
    protected $signature = 'app:sync-introducer-from-salesforce
                            {groupId : The Nodifi broker group ID whose Salesforce Accounts should be backfilled}
                            {--commit : Execute changes (default is dry-run)}';

    protected $description = 'Backfill introducer metadata on existing Nodifi Organisations and Individuals from Salesforce.';

    public function handle(SyncIntroducerFromSalesforceAccount $action): int
    {
        $groupId = $this->argument('groupId');
        $commit = (bool) $this->option('commit');

        if (! $commit) {
            $this->line('<fg=yellow>Dry run - no changes will be made. Pass --commit to execute.</>');
        }

        $this->info("Syncing introducer data for broker group {$groupId}...");

        try {
            $stats = $action->__invoke($groupId, $commit);

            $this->renderSummary($stats, $commit);

            if (! $commit) {
                $this->line('');
                $this->line('<fg=yellow>This was a dry run. Re-run with --commit to write records.</>');
            }

            $this->info('Done.');

            return Command::SUCCESS;
        } catch (Throwable $e) {
            $this->error("Failed: {$e->getMessage()}");
            Log::error('Introducer sync failed', ['groupId' => $groupId, 'exception' => $e]);

            return Command::FAILURE;
        }
    }

    private function renderSummary(SyncIntroducerStats $stats, bool $commit): void
    {
        $label = $commit ? 'Count' : 'Would do';

        $this->line('');
        $this->line('<fg=blue>Accounts > Organisations</>');

        $this->table(
            ['Metric', $label],
            [
                ['Accounts processed', number_format($stats->accountsProcessed)],
                ['Organisations updated', number_format($stats->organisationsUpdated)],
                ['Organisations skipped (Nodifi newer)', number_format($stats->organisationsSkippedNewer)],
                ['Organisations unmatched', number_format($stats->organisationsUnmatched)],
            ],
        );

        $this->line('<fg=blue>Contacts > Individuals</>');

        $this->table(
            ['Metric', $label],
            [
                ['Contacts processed', number_format($stats->contactsProcessed)],
                ['Contacts skipped (not introducer)', number_format($stats->contactsSkippedNotIntroducer)],
                ['Individuals updated', number_format($stats->individualsUpdated)],
                ['Individuals skipped (Nodifi newer)', number_format($stats->individualsSkippedNewer)],
                ['Individuals unmatched', number_format($stats->individualsUnmatched)],
                ['Introducer users attached', number_format($stats->introducerUsersAttached)],
                ['Introducer users skipped (AFX)', number_format($stats->introducerUsersSkippedAfx)],
            ],
        );
    }
}
