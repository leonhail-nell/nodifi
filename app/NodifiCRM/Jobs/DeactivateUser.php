<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use myoutdeskllc\SalesforcePhp\SalesforceApi;
use Saloon\Exceptions\Request\RequestException;

class DeactivateUser extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    public function __construct(public User $user) {}

    public function handle(
        SalesforceApi $salesforce,
    ): void {
        Log::info('Deactivating user in NodifiCRM: '.$this->user->id);

        try {
            $salesforce->updateRecord('User/NodifiUserId__c', $this->user->id, [
                'IsActive' => false,
            ]);

            Log::info('Successfully deactivated user in NodifiCRM', [
                'user_id' => $this->user->id,
            ]);

            Cache::forget("nodificrm.userId.{$this->user->id}");
        } catch (RequestException $e) {
            Log::warning('Unable to deactivate user in NodifiCRM', [
                'user_id' => $this->user->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
