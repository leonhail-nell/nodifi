<?php

declare(strict_types=1);

namespace App\PositiveSalaryPackaging\Jobs;

use App\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;
use RuntimeException;

class SyncIntroducer extends PspJob implements ShouldQueue
{
    public $queue = 'psp';

    public function __construct(public User $introducer) {}

    public function handle(Client $salesforce): void
    {
        $ownerId = config('forrest.psp_credentials.default_owner_id');
        throw_unless(filled($ownerId), new RuntimeException('No default owner found in config'));

        $accountRecordTypeId = data_get($salesforce->query("SELECT Id, Name, sObjectType FROM RecordType WHERE Name = 'Assister - Referrer' AND sObjectType = 'Account'"), 'records.0.Id');
        throw_unless(filled($accountRecordTypeId), new RuntimeException('No Assister Referrer Account RecordType found.'));

        $contactRecordTypeId = data_get($salesforce->query("SELECT Id, Name, sObjectType FROM RecordType WHERE Name = 'Assister - Referrer' AND sObjectType = 'Contact'"), 'records.0.Id');
        throw_unless(filled($accountRecordTypeId), new RuntimeException('No Assister Referrer Contact RecordType found.'));

        $introducerAccountId = data_get($salesforce->query("SELECT Id FROM Account WHERE AFXID__c = '{$this->introducer->default_group_id}'"), 'records.0.Id');
        $introducerContactId = data_get($salesforce->query("SELECT Id FROM Contact WHERE AFXID__c = '{$this->introducer->id}'"), 'records.0.Id');

        $accountData = [
            'Name' => $this->introducer->defaultGroup?->name,
            'Phone' => $this->introducer->defaultGroup?->phone,
            'RecordTypeId' => $accountRecordTypeId,
            'OwnerId' => $ownerId,
            'BillingState' => $this->introducer->defaultGroup?->state?->value,
            'BillingPostalCode' => $this->introducer->defaultGroup?->postcode,
            'AFXID__c' => $this->introducer->default_group_id,
        ];

        Log::info('Syncing PSP Introducer Account', $accountData);

        /** @var array|string|null $response */
        $response = is_null($introducerAccountId)
            ? $salesforce->sobjects('Account', ['method' => 'POST', 'body' => $accountData])
            : $salesforce->sobjects("Account/{$introducerAccountId}", ['method' => 'PATCH', 'body' => Arr::except($accountData, ['OwnerId'])]);

        // Patch response will return a 204 so null body
        throw_unless(is_null($response) || data_get($response, 'success'), new RuntimeException('Failed to Create or Update PSP Account'));

        if (filled($response)) {
            $introducerAccountId = data_get($response, 'id');
        }

        $contactData = [
            'AccountId' => $introducerAccountId,
            'FirstName' => $this->introducer->first_name,
            'LastName' => $this->introducer->last_name,
            'Email' => $this->introducer->email,
            'MobilePhone' => $this->introducer->phone,
            'OwnerId' => $ownerId,
            'AFXID__c' => $this->introducer->id,
            'RecordTypeId' => $contactRecordTypeId,
        ];

        Log::info('Syncing Introducer Contact', $contactData);

        /** @var array|string|null $response */
        $response = is_null($introducerContactId)
            ? $salesforce->sobjects('Contact', ['method' => 'POST', 'body' => $contactData])
            : $salesforce->sobjects("Contact/{$introducerContactId}", ['method' => 'PATCH', 'body' => Arr::except($contactData, ['OwnerId'])]);

        // Patch response will return a 204 so null body
        throw_unless(is_null($response) || data_get($response, 'success'), new RuntimeException('Failed to Create or Update Contact'));
    }
}
