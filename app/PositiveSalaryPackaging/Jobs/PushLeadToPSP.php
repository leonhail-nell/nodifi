<?php

declare(strict_types=1);

namespace App\PositiveSalaryPackaging\Jobs;

use App\Enums\LeadSource;
use App\Models\Application\Lead;
use Exception;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;
use RuntimeException;

class PushLeadToPSP extends PspJob implements ShouldQueue
{
    public $queue = 'psp';

    public function __construct(private Lead $lead) {}

    public function handle(Client $salesforce): void
    {
        if (! $this->lead->application) {
            return;
        }

        // We prevent leads from being pushed to PSP if they are referred to an assister submission hub
        if (filled($this->lead->application->referredTo) && $this->lead->application->referredTo->trigger_assister_submission) {
            Log::info('Referred to is an assister submission, skipping PSP push');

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

        $accountRecordTypeId = data_get($salesforce->query("SELECT Id, Name, sObjectType FROM RecordType WHERE Name = 'PSP - Novated'"), 'records.0.Id');
        throw_unless(filled($accountRecordTypeId), new RuntimeException('Novated RecordType not found.'));

        $queueId = data_get($salesforce->query("SELECT Id FROM Group WHERE Name = 'AFX - Leads'"), 'records.0.Id');
        throw_unless(filled($queueId), new RuntimeException('Cannot find queue for PSP leads'));

        $introducerId = data_get($salesforce->query(sprintf("SELECT Id FROM Contact WHERE AFXID__c = '%s'", $introducer->id)), 'records.0.Id');
        throw_unless(filled($introducerId), new RuntimeException('Introducer not synced to PSP'));

        $data = [
            'FirstName' => $this->lead->person_1_first_name,
            'LastName' => $this->lead->person_1_last_name,
            'Email' => $this->lead->person_1_email,
            'MobilePhone' => $this->lead->person_1_mobile,
            'Phone' => $this->lead->person_1_other_phone,
            'Company' => $this->lead->employer_name,
            'LeadSource' => $this->lead->form?->toLeadSource()->value ?? LeadSource::AssetFinanceExchange->value,
            'RecordTypeId' => $accountRecordTypeId,
            'Description' => $this->lead->notes,
            'Nodifi_Application_GUID__c' => $this->lead->application->guid,
            'Introducer__c' => $introducerId,
            'OwnerId' => $queueId,
            'State' => $introducer->defaultGroup?->state?->value,
        ];

        try {
            Log::info('Push Lead to PSP', ['data' => $data]);
            $response = $salesforce->sobjects('Lead', [
                'method' => 'POST',
                'body' => $data,
            ]);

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
