<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;
use RuntimeException;

class SyncIntroducer extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    public function __construct(public User $introducer, public User $owner) {}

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

        $introducerAccountId = data_get($salesforce->query("SELECT Id FROM Account WHERE NodifiID__c = '{$this->introducer->default_group_id}' AND OwnerId = '{$ownerId}'"), 'records.0.Id');
        $introducerContactId = data_get($salesforce->query("SELECT Id FROM Contact WHERE NodifiID__c = '{$this->introducer->id}' AND OwnerId = '{$ownerId}'"), 'records.0.Id');

        $accountData = [
            'RecordTypeId' => $accountRecordTypeId,
            'EntityType__c' => 'Company',
            'AgreementType__c' => 'LMG',
            'Type' => $this->introducer->defaultGroup->usesMyCrm() ? 'MyCRM' : 'AFX',
            'OwnerId' => $ownerId,
            'Name' => $this->introducer->defaultGroup->name,
            'Email__c' => $this->introducer->defaultGroup->referralAgreementExecutors()->first()?->email,
            'Phone' => $this->introducer->defaultGroup->referralAgreementExecutors()->first()?->phone,
            'BusinessName__c' => $this->introducer->defaultGroup->name,
            'BillingState' => $this->introducer->defaultGroup->state,
            'LMG_ServicePlanName__c' => $this->introducer->defaultGroup?->service_plan_name,
            'LMG_ServicePlanCode__c' => $this->introducer->defaultGroup?->service_plan_code,
            'LMG_EnterpriseId__c' => $this->introducer->defaultGroup?->enterprise_id,
            'IsIntroducer__c' => true,
            'NodifiID__c' => $this->introducer->defaultGroup->id,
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
            'FirstName' => $this->introducer->first_name,
            'LastName' => $this->introducer->last_name,
            'Email' => $this->introducer->email,
            'OtherState' => $this->introducer->state,
            'AccountId' => $introducerAccountId,
            'IsIntroducer__c' => true,
            'NodifiID__c' => $this->introducer->id,
        ];

        $phone = AustralianPhoneNumber::make($this->introducer->phone ?: '');

        $contactData = array_merge($contactData, array_filter([
            'MobilePhone' => $phone->isMobile() ? $this->introducer->phone : null,
            'Phone' => $phone->isLandline() ? $this->introducer->phone : null,
        ]));

        Log::info('Syncing Introducer Contact', $contactData);

        $response = is_null($introducerContactId)
            ? $salesforce->sobjects('Contact', ['method' => 'POST', 'body' => $contactData])
            : $salesforce->sobjects("Contact/{$introducerContactId}", ['method' => 'PATCH', 'body' => $contactData]);

        throw_unless(is_null($response) || data_get($response, 'success'), new RuntimeException('Failed to Create or Update Contact'));
    }
}
