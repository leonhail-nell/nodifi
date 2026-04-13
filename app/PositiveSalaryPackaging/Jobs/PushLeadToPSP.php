<?php

declare(strict_types=1);

namespace App\PositiveSalaryPackaging\Jobs;

use App\Enums\Leads\Source;
use App\Models\Application\Lead;
use App\Salesforce\SalesforceApi;
use Exception;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\Attributes\Queue;
use Illuminate\Support\Facades\Log;
use RuntimeException;

#[Queue('psp')]
class PushLeadToPSP extends PspJob implements ShouldQueue
{
    public function __construct(private Lead $lead) {}

    public function handle(SalesforceApi $salesforce): void
    {
        if (! $this->lead->application) {
            return;
        }

        if (! $this->lead->application->group?->usesPsp()) {
            return;
        }

        if (is_null($this->lead->application->referredBy) || is_null($this->lead->application->referredTo)) {
            Log::info('No introducer found on application, skipping PSP push as old referral structure');

            return;
        }

        SyncIntroducer::dispatchSync($introducer = $this->lead->application->referredBy);

        $accountRecordTypeId = data_get($salesforce->executeQueryRaw("SELECT Id, Name, sObjectType FROM RecordType WHERE Name = 'PSP - Novated'"), 'records.0.Id');
        throw_unless(filled($accountRecordTypeId), new RuntimeException('Novated RecordType not found.'));

        $queueId = data_get($salesforce->executeQueryRaw("SELECT Id FROM Group WHERE Name = 'AFX - Leads'"), 'records.0.Id');
        throw_unless(filled($queueId), new RuntimeException('Cannot find queue for PSP leads'));

        $introducerId = data_get($salesforce->executeQueryRaw(sprintf("SELECT Id FROM Contact WHERE AFXID__c = '%s'", $introducer->id)), 'records.0.Id');
        throw_unless(filled($introducerId), new RuntimeException('Introducer not synced to PSP'));

        $data = [
            'FirstName' => $this->lead->person_1_first_name,
            'LastName' => $this->lead->person_1_last_name,
            'Email' => $this->lead->person_1_email,
            'MobilePhone' => $this->lead->person_1_mobile,
            'Phone' => $this->lead->person_1_other_phone,
            'Company' => $this->lead->employer_name,
            'LeadSource' => $this->lead->form?->toLeadSource()->value ?? Source::ReferralAssetFinanceExchange->value,
            'RecordTypeId' => $accountRecordTypeId,
            'Description' => $this->lead->notes,
            'Nodifi_Application_GUID__c' => $this->lead->application->guid,
            'Introducer__c' => $introducerId,
            'OwnerId' => $queueId,
            'State' => $introducer->defaultGroup?->state?->value,
        ];

        try {
            Log::info('Push Lead to PSP', ['data' => $data]);
            $response = $salesforce->createRecord('Lead', $data);

            if (data_get($response, 'success') === true) {
                Log::info('Lead pushed to PSP', ['response' => $response]);

                // Note: We are updating the lead with a reference to the PSP salesforce record
                $this->lead->update([
                    'nodifi_crm_reference' => data_get($response, 'id'),
                ]);
            } else {
                Log::info('Lead not pushed to PSP', ['response' => $response]);
            }
        } catch (Exception $e) {
            Log::error('Error pushing lead to PSP', [
                'data' => $data,
                'message' => $e->getMessage(),
                'response' => $e instanceof ClientException ? $e->getResponse()->getBody() : '',
            ]);
        }
    }
}
