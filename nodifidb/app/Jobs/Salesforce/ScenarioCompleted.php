<?php

namespace App\Jobs\Salesforce;

use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Models\Application\Lead;
use App\Nodifi\SalesforcePush;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class ScenarioCompleted extends SalesforcePush implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct($event)
    {
        $lead = $event->lead;
        $application = $event->application;
        $assister = $event->assister;

        parent::__construct($application, $lead, $assister);
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        if (blank($this->lead)) {
            return;
        }
        $caseDataJSON = $this->leadData();

        try {
            $caseDataJSON = json_decode($caseDataJSON, true);
            $caseSalesforce = $this->salesforce->fetchCase($caseDataJSON);

            if (blank($caseSalesforce)) {
                $this->createCaseToSalesforce($caseDataJSON);
                $this->createFrontendSubmission();
            } else {
                data_set($caseDataJSON, 'Id', $caseSalesforce);

                $this->updateCaseToSalesforce($caseDataJSON);
            }
        } catch (Throwable $e) {
            Log::error('Salesforce data push failed', [
                'error' => $e->getMessage(),
                'application' => $this->application->id,
            ]);
        }
    }

    public function leadData()
    {
        $finalJSONList = [

            'Finance_For_Business_Purposes__c' => $this->lead->finance_for_business_purposes ?? null,
            'Additional_Information__c'        => $this->lead->notes,
            'Subject'                          => 'Scenario - '.DataHelpers::sanitizeNames($this->lead->name),
            'Description'                      => $this->lead->description,
            'Strengths__c'                     => $this->lead->strengths,
            'Concerns__c'                      => $this->lead->concerns,
            'ABN__c'                           => $this->lead->business_1_abn_number ?? null,
            'GST_Registered__c'                => (strtolower($this->lead->business_1_gst_registered) == 'yes' ? true : false) ?? null,
            'Financials_Available__c'          => $this->lead->financials_available,
            'Partition__c'                     => $this->partition,
            'Channel__c'                       => $this->channel,
            'RecordTypeID'                     => config('salesforce.recordtypes.scenario'),

        ];

        // * Set Introducer / Introducer Support -------------------------

        $introducer = Helpers::setIntroducerAndSupport($this->application, 'Case', Lead::EVENTS['created']);

        if (! empty($introducer)) {
            $finalJSONList = array_merge($finalJSONList, $introducer);
        }

        return json_encode($finalJSONList);
    }
}
