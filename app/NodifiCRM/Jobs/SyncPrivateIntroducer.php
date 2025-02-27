<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Leads\Data\IntroducerData;
use App\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;
use RuntimeException;

class SyncPrivateIntroducer extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    public function __construct(public IntroducerData $introducer, public User $owner) {}

    public function handle(Client $salesforce): void
    {
        $ownerId = data_get($salesforce->query(sprintf("SELECT Id FROM User WHERE NodifiUserId__c = '%s'", $this->owner->id)), 'records.0.Id');
        throw_unless($ownerId, new RuntimeException("No Salesforce User found for user {$this->owner->id}"));

        $recordTypes = collect($salesforce->query("SELECT Id, Name, sObjectType FROM RecordType WHERE sObjectType = 'Account' OR sObjectType = 'Contact'")['records']);
        throw_unless($recordTypes->count(), new RuntimeException('No RecordTypes found.'));

        $accountRecordTypeId = $recordTypes->where('SobjectType', 'Account')->where('Name', 'Organisation')->pluck('Id')->first();
        throw_unless($accountRecordTypeId, new RuntimeException('No RecordTypeId found for Account - Organisation'));

        $contactRecordTypeId = $recordTypes->where('SobjectType', 'Contact')->where('Name', 'Contact')->pluck('Id')->first();
        throw_unless($accountRecordTypeId, new RuntimeException('No RecordTypeId found for Contact - Contact'));

        $introducerAccountId = data_get($salesforce->query("SELECT Id FROM Account WHERE NodifiID__c = '{$this->introducer->businessHash()}' AND OwnerId = '{$ownerId}'"), 'records.0.Id');
        $introducerContactId = data_get($salesforce->query("SELECT Id FROM Contact WHERE NodifiID__c = '{$this->introducer->individualHash()}' AND OwnerId = '{$ownerId}'"), 'records.0.Id');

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
            ? $salesforce->sobjects('Account', ['method' => 'POST', 'body' => $accountData])
            : $salesforce->sobjects("Account/{$introducerAccountId}", ['method' => 'PATCH', 'body' => $accountData]);

        // Patch response will return a 204 so null body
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
            ? $salesforce->sobjects('Contact', ['method' => 'POST', 'body' => $contactData])
            : $salesforce->sobjects("Contact/{$introducerContactId}", ['method' => 'PATCH', 'body' => $contactData]);

        throw_unless(is_null($response) || data_get($response, 'success'), new RuntimeException('Failed to Create or Update Contact'));
    }
}
