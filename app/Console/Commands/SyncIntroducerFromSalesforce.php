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
                            {accountId : The Salesforce Account ID to sync}';

    protected $description = 'Gap-fill and create referrer user accounts for a Salesforce introducer Account.';

    public function handle(SyncIntroducerFromSalesforceAccount $action): int
    {
        $accountId = $this->argument('accountId');

        $this->info("Syncing introducer account {$accountId}...");

        try {
            $action->__invoke($accountId);
            $this->info('Done.');

            return Command::SUCCESS;
        } catch (Throwable $e) {
            $this->error("Failed: {$e->getMessage()}");
            Log::error('Introducer sync failed', ['accountId' => $accountId, 'exception' => $e]);

            return Command::FAILURE;
        }
    }
}
