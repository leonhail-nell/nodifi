<?php

declare(strict_types=1);

namespace App\Jobs\Salesforce;

use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\Lead;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\SalesforcePush;
use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use App\Nodifi\Services\LeadExpandService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Throwable;

class LeadCompleted extends SalesforcePush implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct($event)
    {
        $lead = $event->lead;
        $application = $event->application;
        $assister = $event->assister;

        parent::__construct($application, $lead, $assister);
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (blank($this->lead)) {
            return;
        }

        // We want to exit asap if flow from AFX and referredTo shouldn't trigger SF Levin
        if (filled($this->application?->referredTo) && $this->application->referredTo->trigger_assister_submission === false) {
            Log::info('Referral hub does not support assister submission.');

            return;
        }

        $this->updateReferredForApplication();

        try {
            $leadDataJSON = $this->leadData();
            $RelatedDataJSON = $this->leadRelatedData();

            $leadData = [
                'Lead_Data__c' => $leadDataJSON,
                'Lead_Related_Data__c' => $RelatedDataJSON,
            ];

            $leadDataJSON = json_decode($leadDataJSON, true);

            $leadSalesforce = $this->salesforce->fetchLead($leadDataJSON);

            if (blank($leadSalesforce)) {
                $sfLeadId = $this->createLeadToSalesforce($leadDataJSON, $leadData);

                if ($this->lead?->form?->isAgilityReferral() ?: false) {
                    $this->createFileNote($sfLeadId, $this->getAgilityReferralFilenoteData());
                }

                $this->createNodifiCxFileNote($sfLeadId);

                $this->createFrontendSubmission();
            } else {
                data_set($leadData, 'Id', $leadSalesforce);

                $this->updateLeadToSalesforce($leadDataJSON, $leadData);

                $this->createNodifiCxFileNote($leadSalesforce);
            }

            if (! $this->lead?->form?->isScenario()) {
                $this->resetTargetOfReferralLeads();

                if (is_null($this->lead?->application_type)) {
                    $this->lead?->update(['application_type' => $this->application?->applicationType()]);
                }

                App::make(LeadExpandService::class, [
                    'data' => $this->application,
                    'isQueryService' => false,
                ])->expandTo($this->lead);

                $this->runCalculate();
            }
        } catch (Throwable $e) {
            $this->failed(DataHelpers::makePrettyException($e));

            Log::error('Salesforce data push failed', [
                'error' => $e->getMessage(),
                'application' => $this->application?->id,
            ]);
        }
    }

    public function leadData()
    {
        $finalJSONList = [
            'Finance_For_Business_Purposes__c' => $this->lead?->finance_for_business_purposes ?? null,
            'Loan_Type__c' => $this->lead?->salesforce_loan_type,
            'Bypass_Dupecheck__c' => true,
            'Email' => $this->lead?->person_1_email,
            'FirstName' => $this->lead?->person_1_first_name,
            'LastName' => $this->lead?->person_1_last_name ?? 'Unknown',
            'MiddleName' => $this->lead?->person_1_middle_name,
            'MobilePhone' => $this->lead?->person_1_mobile,
            'Inbound_Submission_Comments__c' => $this->lead?->notes,
            'RecordTypeId' => Helpers::getLeadRecordType($this->lead?->loan_type),
            'Closed_Reason__c' => null,
            'From_Positive_Path__c' => false,
            'Latest_Comment__c' => null,
            'Lead_Creation_Method__c' => 'Frontend Load',
            'Positive_Path_Latest_Screen__c' => 'LPA - Roles',
            'Selected_Path__c' => 'Lead Preliminary Assessment',
            'Stage__c' => 'Open',
            'Status' => 'New',
            'Channel__c' => $this->channel,
            'Partition__c' => $this->partition,
            'NODIFI_Submission_Type__c' => $this->getSubmissionType(),
            'Lead_Loan_Amount__c' => $this->lead?->purchase_1_purchase_price ?? 0,
            'Purchase_Price__c' => $this->lead?->purchase_1_purchase_price ?? null,
            'Is_FullApp__c' => false,
            'LeadSource' => $this->getLeadSource($this->lead?->form),
            'Is_Hybrid_TnF__c' => $this->application?->hybrid_tnf ? true : false,
            'Referral_Type__c' => $this->application?->salesforce_referral_type,
            'Primary_Location__c' => Helpers::getLocation(['postcode' => $this->lead?->person_1_address_1_postcode, 'suburb' => $this->lead?->person_1_address_1_suburb]),
            'Referral_Partner__c' => data_get($this->application?->meta_data, 'form-data.partnerid') ?? null,
            'Introducer__c' => data_get($this->application?->meta_data, 'form-data.relid') ?? null,
            'Lead_Quality__c' => $this->lead?->lead_type,
        ];

        if (blank($finalJSONList['Introducer__c'])) {
            // * Set Introducer / Introducer Support -------------------------

            $introducer = Helpers::setIntroducerAndSupport($this->application, 'Lead', Lead::EVENTS['created']);

            if (! blank($introducer)) {
                $finalJSONList = array_merge($finalJSONList, $introducer);
            }
        }

        return json_encode($finalJSONList);
    }

    public function leadRelatedData()
    {
        $finalJSONList = [
            [
                'application' => [
                    'attributes' => [
                        'type' => 'Application__c',
                    ],
                    'Application_External_Id__c' => 'levin-'.$this->levin.'-Application__c-0',
                    'Primary_Applicant__c' => $this->lead?->person_1_first_name.' '.$this->lead?->person_1_last_name,
                ],
            ],
        ];

        return json_encode($finalJSONList);
    }

    public function getAgilityReferralFilenoteData()
    {
        return implode('<br />', [
            'Your Name: '.data_get($this->application?->meta_data, 'form-data.your-name'),
            'Your Email: '.data_get($this->application?->meta_data, 'form-data.your-email'),
            'Your Number: '.data_get($this->application?->meta_data, 'form-data.your-number'),
            'State: '.data_get($this->application?->meta_data, 'form-data.state'),
            'Aggregator: '.data_get($this->application?->meta_data, 'form-data.aggregator'),
        ]);
    }

    private function runCalculate()
    {
        Service::$routeName = 'calculate';

        (new CalculateService([
            'data' => [
                'application-id' => $this->application?->id,
            ],
        ], false))->run();
    }

    private function resetTargetOfReferralLeads()
    {
        if ($this->lead?->form?->isTickNFlick()
            || $this->lead?->form?->isAfxTickFlick()
            || $this->lead?->form?->isNodifiCx()
            || $this->lead?->form?->isMyCrmTickFlick()) {
            return;
        }

        $this->application?->forceFill(['target' => null])->save();
    }

    private function getLeadSource(?Form $lead)
    {
        return match (true) {
            $lead?->isAgilityReferral() => 'Nodifi - Unbounce',
            $lead?->isAfxTickFlick() => $lead->toLeadSource()->value,
            $lead?->isMyCrmTickFlick() => $lead->toLeadSource()->value,
            $lead?->isPriceMyCar() => $lead->value,
            $lead?->isLeadify() => $lead->value,
            $lead?->isCarBuyers() => $lead->value,
            $lead?->isNodifiCx() => $lead->value,
            $lead?->isEmbr() => $lead->value,
            default => null,
        };
    }

    private function getSubmissionType()
    {
        return match (true) {
            $this->lead?->form?->isAgilityReferral() => 'Lead',
            $this->lead?->form?->isAfxTickFlick() => 'Lead',
            $this->lead?->form?->isMyCrmTickFlick() => 'Lead',
            $this->partition === 'Nodifi' && is_null($this->getLeadSource($this->lead?->form)) => Helpers::setSubmissionType($this->application),
            default => null
        };
    }

    private function createNodifiCxFileNote(string $salesforceLeadId)
    {
        if ($this->lead?->form?->isNodifiCx()) {
            $this->createFileNote($salesforceLeadId, $this->nodifiCxFilenoteData());
        }
    }

    private function nodifiCxFilenoteData()
    {
        $occupancy = $this->application?->occupancies->first();
        $income = $this->application?->incomes->first();

        return View::make('salesforce.nodifi-cx-file-note', [
            'assetType' => data_get($this->application, 'loan.lead_purpose'),
            'requestedAmount' => data_get($this->application, 'loan.lead_loan_amount'),
            'requestedTerm' => data_get($this->application, 'loan.requested_term_months'),
            'saleType' => data_get($this->application, 'loan.sale_type'),
            'residentialSituation' => $occupancy?->residential_situation,
            'residentialMoveInDate' => $occupancy?->start_date?->format('Y-m-d'),
            'employmentSituation' => $income?->income_situation,
            'employmentStatus' => $income?->employment_job_status,
            'employmentStartDate' => $occupancy?->start_date?->format('Y-m-d'),
            'selectedLender' => data_get($this->application, 'loan.quoted_lender_selected'),
            'quotedTerm' => data_get($this->application, 'loan.quoted_term_months'),
            'quotedMonthlyRepayments' => data_get($this->application, 'loan.quoted_monthly_payments'),
            'quotedNaf' => data_get($this->application, 'loan.quoted_naf'),
            'quotedBalloon' => data_get($this->application, 'loan.quoted_balloon'),
            'quotedBaseRate' => data_get($this->application, 'loan.quoted_base_rate'),
            'quotedCustomerRate' => data_get($this->application, 'loan.quoted_customer_rate'),
            'quotedBankFees' => data_get($this->application, 'loan.quoted_bank_fees'),
            'quotedBrokerFee' => data_get($this->application, 'loan.quoted_broker_fee'),
        ])->render();
    }

    /**
     * We want to update applications from external sources to be accessible through the AFX dashboard.
     * This is to ensure that those who trigger leads through JSON api integration have access to track
     * their leads through the AFX dashboard.
     */
    private function updateReferredForApplication(): void
    {
        if (is_null($this->application?->owner) || (filled($this->application->referredTo) && filled($this->application->referredBy))) {
            Log::info('Application missing an owner or already has a referredTo and referredBy set.', [
                'applicationGuid' => $this->application?->guid,
                'ownerId' => $this->application?->owner_user_id,
                'referredToId' => $this->application?->referred_to_id,
                'referredById' => $this->application?->referred_by_id,
            ]);

            return;
        }

        // Only AssisterSubmission referral hub is LMGAF (Levin)
        $this->application->referredTo()->associate(ReferralHub::triggerAssisterSubmission()->first());
        $this->application->referredBy()->associate($this->application->owner);
        $this->application->save();
    }
}
