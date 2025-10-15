<?php

declare(strict_types=1);

namespace App\PositiveSalaryPackaging\Jobs;

use App\User;
use Illuminate\Container\Attributes\Config;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use myoutdeskllc\SalesforcePhp\SalesforceApi;
use RuntimeException;

class SyncIntroducer extends PspJob implements ShouldQueue
{
    public $queue = 'psp';

    public function __construct(public User $introducer) {}

    public function handle(
        SalesforceApi $salesforce,
        #[Config('services.salesforce.instances.psp.default_owner_id')] ?string $ownerId,
    ): void {
        throw_unless(filled($ownerId), new RuntimeException('No default owner found in config'));
        throw_unless($this->introducer->defaultGroup, new RuntimeException('No default group found for introducer'));

        // Get record types using raw queries (PSP-specific names)
        $accountRecordTypeId = data_get($salesforce->executeQueryRaw("SELECT Id, Name, sObjectType FROM RecordType WHERE Name = 'Assister - Referrer' AND sObjectType = 'Account'"), 'records.0.Id');
        throw_unless(filled($accountRecordTypeId), new RuntimeException('No Assister Referrer Account RecordType found.'));

        $contactRecordTypeId = data_get($salesforce->executeQueryRaw("SELECT Id, Name, sObjectType FROM RecordType WHERE Name = 'Assister - Referrer' AND sObjectType = 'Contact'"), 'records.0.Id');
        throw_unless(filled($contactRecordTypeId), new RuntimeException('No Assister Referrer Contact RecordType found.'));

        // Find existing records using raw queries (PSP-specific AFXID__c field)
        $introducerAccountId = data_get($salesforce->executeQueryRaw("SELECT Id FROM Account WHERE AFXID__c = '{$this->introducer->default_group_id}'"), 'records.0.Id');
        $introducerContactId = data_get($salesforce->executeQueryRaw("SELECT Id FROM Contact WHERE AFXID__c = '{$this->introducer->id}'"), 'records.0.Id');

        // Prepare account data
        $accountData = [
            'Name' => $this->introducer->defaultGroup->name,
            'Phone' => $this->introducer->defaultGroup->phone,
            'RecordTypeId' => $accountRecordTypeId,
            'OwnerId' => $ownerId,
            'BillingState' => $this->introducer->defaultGroup->state?->value,
            'BillingPostalCode' => $this->introducer->defaultGroup->postcode,
            'AFXID__c' => $this->introducer->default_group_id,
        ];

        Log::info('Syncing PSP Introducer Account', $accountData);

        // Create or update account
        $response = $introducerAccountId
            ? $salesforce->updateRecord('Account', $introducerAccountId, collect($accountData)->except(['OwnerId'])->toArray())
            : $salesforce->createRecord('Account', $accountData);

        throw_unless(is_null($response) || data_get($response, 'success'), new RuntimeException('Failed to Create or Update PSP Account'));

        if (filled($response) && isset($response['id'])) {
            $introducerAccountId = $response['id'];
        }

        // Prepare contact data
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

        // Create or update contact
        $response = $introducerContactId
            ? $salesforce->updateRecord('Contact', $introducerContactId, collect($contactData)->except(['OwnerId'])->toArray())
            : $salesforce->createRecord('Contact', $contactData);

        throw_unless(is_null($response) || data_get($response, 'success'), new RuntimeException('Failed to Create or Update Contact'));
    }
}
