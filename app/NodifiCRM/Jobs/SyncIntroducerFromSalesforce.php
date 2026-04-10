<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Actions\Crm\SyncIntroducerFromSalesforceAccount;
use Illuminate\Contracts\Queue\ShouldQueue;

final class SyncIntroducerFromSalesforce extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    public function __construct(public readonly string $accountId) {}

    public function handle(SyncIntroducerFromSalesforceAccount $action): void
    {
        $action->__invoke($this->accountId);
    }
}
