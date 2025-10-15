<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Leads\Data\IntroducerData;
use App\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use myoutdeskllc\SalesforcePhp\SalesforceApi;
use RuntimeException;

class SyncPrivateIntroducer extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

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

        Log::info('Syncing Introducer Account', $accountData);

        $response = is_null($introducerAccountId)
            ? $salesforce->createRecord('Account', $accountData)
            : $salesforce->updateRecord('Account', $introducerAccountId, $accountData);

        // Update response will return success flag, create will return success flag with id
        throw_unless(is_null($response) || data_get($response, 'success'), new RuntimeException('Failed to Create or Update Account'));

        if (filled($response)) {
            $introducerAccountId = data_get($response, 'id');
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

        Log::info('Syncing Introducer Contact', $contactData);

        $response = is_null($introducerContactId)
            ? $salesforce->createRecord('Contact', $contactData)
            : $salesforce->updateRecord('Contact', $introducerContactId, $contactData);

        throw_unless(is_null($response) || data_get($response, 'success'), new RuntimeException('Failed to Create or Update Contact'));
    }
}
