<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Leads\Data\IntroducerData;
use App\Salesforce\SalesforceApi;
use App\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\Attributes\Queue;
use Illuminate\Support\Facades\Log;
use RuntimeException;

#[Queue('nodificrm')]
class SyncPrivateIntroducer extends NodifiCrmJob implements ShouldQueue
{
    public function __construct(public IntroducerData $introducer, public User $owner) {}

    public function handle(SalesforceApi $salesforce): void
    {
        $ownerId = data_get($salesforce->executeQueryRaw(sprintf("SELECT Id FROM User WHERE NodifiUserId__c = '%s'", $this->owner->id)), 'records.0.Id');
        throw_unless($ownerId, new RuntimeException("No Salesforce User found for user {$this->owner->id}"));

        $recordTypes = collect($salesforce->executeQueryRaw("SELECT Id, Name, sObjectType FROM RecordType WHERE sObjectType = 'Account' OR sObjectType = 'Contact'")['records']);
        throw_unless($recordTypes->count(), new RuntimeException('No RecordTypes found.'));

        $accountRecordTypeId = $recordTypes->where('SobjectType', 'Account')->where('Name', 'Organisation')->pluck('Id')->first();
        throw_unless($accountRecordTypeId, new RuntimeException('No RecordTypeId found for Account - Organisation'));

        $contactRecordTypeId = $recordTypes->where('SobjectType', 'Contact')->where('Name', 'Contact')->pluck('Id')->first();
        throw_unless($accountRecordTypeId, new RuntimeException('No RecordTypeId found for Contact - Contact'));

        $introducerAccountId = data_get($salesforce->executeQueryRaw("SELECT Id FROM Account WHERE NodifiID__c = '{$this->introducer->businessHash()}' AND OwnerId = '{$ownerId}'"), 'records.0.Id');
        $introducerContactId = data_get($salesforce->executeQueryRaw("SELECT Id FROM Contact WHERE NodifiID__c = '{$this->introducer->individualHash()}' AND OwnerId = '{$ownerId}'"), 'records.0.Id');

        $accountData = [
            'RecordTypeId' => $accountRecordTypeId,
            'EntityType__c' => 'Company',
            'AgreementType__c' => 'Private - Unpaid',
            'Type' => 'Other Broker',
            'OwnerId' => $ownerId,
            'Name' => $this->introducer->businessName,
            'Email__c' => $this->introducer->email,
            'Phone' => $this->introducer->phone,
            'BusinessName__c' => $this->introducer->businessName,
            'IsIntroducer__c' => true,
            'NodifiID__c' => $this->introducer->businessHash(),
        ];

        Log::info('Syncing Private Introducer Account', $accountData);

        if (is_null($introducerAccountId)) {
            $response = $salesforce->createRecord('Account', $accountData);

            // Create response will return a success flag
            throw_unless(data_get($response, 'success'), 'Failed to create private introducer account.');

            $introducerAccountId = data_get($response, 'id');
        } else {
            // Update will return 204 (thus no body, which returns as empty array), or throw an exception
            $salesforce->updateRecord('Account', $introducerAccountId, $accountData);
        }

        $contactData = [
            'RecordTypeId' => $contactRecordTypeId,
            'OwnerId' => $ownerId,
            'FirstName' => $this->introducer->firstName,
            'LastName' => $this->introducer->lastName,
            'MobilePhone' => $this->introducer->phone,
            'Email' => $this->introducer->email,
            'AccountId' => $introducerAccountId,
            'IsIntroducer__c' => true,
            'NodifiID__c' => $this->introducer->individualHash(),
        ];

        Log::info('Syncing Private Introducer Contact', $contactData);

        if (is_null($introducerContactId)) {
            $response = $salesforce->createRecord('Contact', $contactData);

            // Create response will return a success flag
            throw_unless(data_get($response, 'success'), new RuntimeException('Failed to create private introducer contact.'));
        } else {
            // Update will return 204 (thus no body, which returns as empty array), or throw an exception
            $salesforce->updateRecord('Contact', $introducerContactId, $contactData);
        }
    }
}
