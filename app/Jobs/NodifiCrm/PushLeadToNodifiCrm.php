<?php

declare(strict_types=1);

namespace App\Jobs\NodifiCrm;

use App\Enums\YesNo;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\Form;
use Exception;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;

class PushLeadToNodifiCrm extends NodifiCrmJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(public Lead $lead)
    {
    }

    public function handle(Client $salesforce): void
    {
        if ($this->lead->form === Form::nodifiCRM()) {
            return;
        }

        if (! $this->lead->application) {
            return;
        }

        if (! $this->lead->application->group->usesNodifiCrm()) {
            return;
        }

        $data = array_filter([
            'NodifiLead__c' => $this->lead->id,
            'NodifiApplication__c' => $this->lead->application->id,
            'BrokerGroupId__c' => $this->lead->application->group->id,
            'LoanType__c' => $this->lead->loan_type,
            'Email' => $this->lead->person_1_email,
            'FinanceForBusinessUse__c' => $this->lead->finance_for_business_purposes ?: YesNo::No->value,
            'IndividualEmail__c' => $this->lead->person_1_email,
            'FirstName' => $this->lead->person_1_first_name,
            'LastName' => $this->lead->person_1_last_name,
            'MobilePhone' => $this->lead->person_1_mobile,
            'IndividualFirstName__c' => $this->lead->person_1_first_name,
            'IndividualLastName__c' => $this->lead->person_1_last_name,
            'IndividualMobilePhone__c' => $this->lead->person_1_mobile,
            'LeadType__c' => 'Individual',
            'PreferredLoanAmount__c' => $this->lead->application->loan?->lead_loan_amount,
            'NodifiApplicationExternalID__c' => $this->lead->application->guid,
            'LeadSource' => $this->lead->form?->toLeadSource()->value,
        ]);

        try {
            $sfUser = $salesforce->query(sprintf("SELECT Id FROM User WHERE NodifiUserId__c = '%s'", $this->lead->application->owner->id));

            $ownerId = (data_get($sfUser, 'totalSize') === 1) ? data_get($sfUser, 'records.0.Id') : null;

            $data = array_filter(Arr::add($data, 'OwnerId', $ownerId));

            $response = $salesforce->sobjects('Lead', [
                'method' => 'POST',
                'body' => $data,
            ]);

            if (data_get($response, 'success') === true) {
                Log::info('Lead pushed to NodifiCRM', ['response' => $response]);

                $this->lead->update([
                    'nodifi_crm_reference' => data_get($response, 'id'),
                ]);
            } else {
                Log::info('Lead not pushed to NodifiCRM', ['response' => $response]);
            }
        } catch (Exception $e) {
            Log::error('Error pushing lead to NodifiCrm', [
                'data' => $data,
                'message' => $e->getMessage(),
                'response' => $e instanceof ClientException ? $e->getResponse()->getBody() : '',
            ]);
        }
    }
}
