<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Salesforce\SalesforceApi;
use App\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\Attributes\Queue;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Saloon\Exceptions\Request\RequestException;

#[Queue('nodificrm')]
class SyncUserStatusToNodifiCRM extends NodifiCrmJob implements ShouldQueue
{
    public function __construct(public User $user) {}

    public function handle(
        SalesforceApi $salesforce,
    ): void {
        Log::info('Updating user status '.$this->user->active.' in NodifiCRM: '.$this->user->id);

        try {
            $salesforce->updateRecord('User/NodifiUserId__c', $this->user->id, [
                'IsActive' => (bool) ($this->user->active),
            ]);

            Log::info('Successfully updated the user status in NodifiCRM', [
                'user_id' => $this->user->id,
                'status' => $this->user->active,
            ]);

            Cache::forget("nodificrm.userId.{$this->user->id}");
        } catch (RequestException $e) {
            Log::warning('Unable to update user status in NodifiCRM', [
                'user_id' => $this->user->id,
                'status' => $this->user->active,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
