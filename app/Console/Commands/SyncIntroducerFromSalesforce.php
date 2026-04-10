<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\Crm\SyncIntroducerFromSalesforceAccount;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

final class SyncIntroducerFromSalesforce extends Command
{
    protected $signature = 'app:sync-introducer-from-salesforce
                            {groupId : The Nodifi Group ID of the introducer to sync}';

    protected $description = 'Gap-fill and create referrer user accounts for a Salesforce introducer Account.';

    public function handle(SyncIntroducerFromSalesforceAccount $action): int
    {
        $groupId = $this->argument('groupId');

        $this->info("Syncing introducer for group {$groupId}...");

        try {
            $action->__invoke($groupId);
            $this->info('Done.');

            return Command::SUCCESS;
        } catch (Throwable $e) {
            $this->error("Failed: {$e->getMessage()}");
            Log::error('Introducer sync failed', ['groupId' => $groupId, 'exception' => $e]);

            return Command::FAILURE;
        }
    }
}
