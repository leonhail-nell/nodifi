<?php

declare(strict_types=1);

namespace App\Jobs\Ultimo;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead as NodifiLead;
use App\Models\Ultimo\Lead;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class PushLeadToUltimo implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    private Application $application;

    public function __construct(private NodifiLead $lead, private Group $group)
    {
        $config = config('database.connections.ultimo');

        config()->set('database.connections.soql', $config);
        config()->set('eloquent_sf.forrest.credentials', $config);
        config()->set('forrest.credentials', $config);

        $this->application = $lead->application;

    }

    public function handle(): void
    {
        if (! $this->application->group->usesUltimoCrm()) {
            return;
        }

        if (! $this->lead->expanded) {
            $this->lead->update(['should_expand' => true]);
            $this->lead->refresh();
        }

        $data = [
            'BrokerGroupId__c' => $this->group->id,
            'ApplicationType__c' => $this->lead->application_type,
            'LoanType__c' => $this->lead->loan_type,
            'Email' => $this->lead->person_1_email,
            'FinanceForBusinessUse__c' => $this->lead->finance_for_business_purposes,
            'IndividualEmail__c' => $this->lead->person_1_email,
            'FirstName' => $this->lead->person_1_first_name,
            'LastName' => $this->lead->person_1_last_name,
            'MobilePhone' => $this->lead->person_1_mobile,
            'IndividualFirstName__c' => $this->lead->person_1_first_name,
            'IndividualLastName__c' => $this->lead->person_1_last_name,
            'IndividualMobilePhone__c' => $this->lead->person_1_mobile,
            'LeadType__c' => 'Individual',
            'LoanAmount__c' => $this->lead->application->loan?->lead_loan_amount,
            'NodifiApplicationExternalID__c' => $this->lead->application->guid,
            'NodifiIntroducer__c' => (string) $this->lead->application->owner->id,
            'NodifiIntroducerGroup__c' => (string) $this->lead->application->group_id,
            'NodifiIntroducerName__c' => $this->lead->application->owner->name,
            'NodifiIntroducerEmail__c' => $this->lead->application->owner->email,
        ];

        try {
            Lead::create($data);
        } catch (Exception $e) {
            Log::error('Error pushing lead into Ultimo', [
                'data' => $data,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
