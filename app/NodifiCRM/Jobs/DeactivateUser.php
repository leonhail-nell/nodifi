<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;

class DeactivateUser extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    public function __construct(public User $user) {}

    public function handle(Client $salesforce): void
    {
        Log::info('Deactivating user in NodifiCRM: '.$this->user->id);

        $salesforce->sobjects("User/NodifiUserId__c/{$this->user->id}", [
            'method' => 'PATCH',
            'body' => [
                'IsActive' => false,
            ],
        ]);
    }
}
