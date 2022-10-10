<?php

namespace App\Nodifi;

use App\Http\Controllers\SalesforceDataController;
use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Nodifi\Enum\Values\Assister as AssisterSlug;
use App\Models\Application\AssisterSubmission;
use App\Models\Application\Lead;
use App\Models\Flex\Flow;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Mapping\Salesforce\FrontendSubmission;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;

abstract class SalesforcePush
{
    public ?Application $application;
    public ?Flow $flow;
    public ?Lead $lead;
    public ?AssisterSlug $assister;
    public $levin;
    public $partition;
    public $channel;
    public $assisterSub;
    public $salesforce;
    public $auth;
    public $ip;
    public $client;
    
    public function __construct(?Application $application, ?Lead $lead = null, ?AssisterSlug $assister, ?Flow $flow = null, $auth = null, $ip = null, $client = null)
    {
        $this->application = $application;
        $this->flow = $flow;
        $this->lead = $lead;
        $this->levin = time();
        $this->partition = $this->application->getPartition();
        $this->channel = $this->application->getChannel();

        $this->salesforce = App::make(SalesforceDataController::class);
        $this->auth = $auth;
        $this->ip = $ip;
        $this->client = $client;

        $this->assister = $assister;

        $this->createAssisterSub($this->assister->value);
        $this->assisterSub = $this->application->assisterSubmissions()->active()->first();
    }

    public function createAssisterSub()
    {
        if ($this->hasActiveAssisterSub()) {
            return;
        }

        AssisterSubmission::make(['active' => 1])
            ->application()->associate($this->application)
            ->assister()->associate(Assister::firstWhere('slug', $this->assister->value))
            ->save();
    }

    public function hasActiveAssisterSub(): bool
    {
        return $this->application->assisterSubmissions()->active()->exists();
    }

    public function createLeadToSalesforce($leadDataJSON, $leadData)
    {
        if (blank(data_get($leadDataJSON, 'LastName')) &&
            blank((data_get($leadDataJSON, 'MobilePhone')) ||
            blank(data_get($leadDataJSON, 'Email')))
        ) {
            return;
        }

        $sf_object_id = $this->salesforce->insertSalesforceObj('Lead', array_merge($leadDataJSON, $leadData), $this->application);

        if (is_array($sf_object_id)) {
            return $this->failed();
        }

        Log::info('Created Lead Record in Salesforce. ', [
            'application_id' => $this->application->id,
            'sf_lead_id' => $sf_object_id,
        ]);

        $this->success($sf_object_id);

        return $sf_object_id;
    }

    public function createCaseToSalesforce($caseDataJSON)
    {
        $sf_object_id = $this->salesforce->insertSalesforceObj('Case', $caseDataJSON, $this->application);

        if (is_array($sf_object_id)) {
            return $this->failed();
        }

        Log::info('Created Case Record in Salesforce. ', [
            'application_id' => $this->application->id,
            'sf_case_id' => $sf_object_id,
        ]);

        $this->success($sf_object_id, 'Case');

        return $sf_object_id;
    }

    public function updateCaseToSalesforce($caseDataJSON)
    {
        $sf_object_id = $this->salesforce->updateSalesforceObj('Case', $caseDataJSON, $this->application);

        if (is_array($sf_object_id)) {
            return $this->failed('Case');
        }

        Log::info('Updated Case Record in Salesforce. ', [
            'application_id' => $this->application->id,
            'sf_case_id' => $sf_object_id,
        ]);

        $this->success($sf_object_id, 'Case');

        return $sf_object_id;
    }

    public function updateLeadToSalesforce($leadDataJSON, $leadData)
    {
        $opportunityID = $this->salesforce->fetchConvertedOpportunityId(data_get($leadData, 'Id'));

        if (! blank($opportunityID)) {
            Log::error('Cannot update the lead. Lead already converted to an Opportunity. ', [
                'opportunity_id' => $opportunityID,
            ]);

            return;
        }

        $leadDataJSON = Arr::except($leadDataJSON, ['Stage_c', 'Status']);

        if (is_null(data_get($leadData, 'Id'))) {
            return $this->failed();
        }

        $this->salesforce->updateSalesforceObj('Lead', array_merge($leadDataJSON, $leadData), $this->application);

        $this->success(data_get($leadData, 'Id'));

        Log::info('Updated Lead Record. ', [
            'application_id' => $this->application->id,
            'sf_lead_id' => data_get($leadData, 'Id'),
        ]);
    }

    public function createFrontendSubmission()
    {
        $this->assisterSub->fresh();
        if (is_null($this->assisterSub->external_reference)) {
            return;
        }

        $feSubmissionData = App::make(FrontendSubmission::class, [
            'application' => $this->application,
            'assisterSub'  => $this->assisterSub,
            'lead' => $this->lead ?? null,
            'flow'  => $this->flow ?? null,

        ])->mapData();

        if (blank($feSubmissionData)) {
            return;
        }

        $sf_fe_submission_id = $this->salesforce->insertSalesforceObj('Frontend_Submission__c', $feSubmissionData, $this->application);

        $this->assisterSub->fresh();
        $this->assisterSub->update([
            'external_data' => [
                'sf-frontend-submission' => $sf_fe_submission_id,
            ],
        ]);

        Log::info('Created FE Submission Record. ', [
            'application_id' => $this->application->id,
            'sf_frontend_submission' => $sf_fe_submission_id,
        ]);
    }

    private function getSFApplicationNumber(string $sfObjectId, string $salesforceObj = 'Lead') : string
    {
       switch ($salesforceObj) {
        case 'Opportunity':
            return $this->salesforce->fetchOppNumber($sfObjectId);
            break;
        case 'Case':
            return $this->salesforce->fetchCaseApplicationNumber($sfObjectId);
            break;
        default:
            return $this->salesforce->fetchLeadEnquiryNumber($sfObjectId);
            break;
       }

    }

    public function success(string $sfObjectId, string $salesforceObj = 'Lead')
    {
        $this->assisterSub->update([
            'external_reference' => $sfObjectId,
            'external_data' =>  [
                'sf-'.strtolower($salesforceObj) => $sfObjectId,
                'sf-application-number' => $this->getSFApplicationNumber($sfObjectId, $salesforceObj),
            ],
        ]);

        if ($salesforceObj === 'Case') {
            $this->application->update([
                'status' => null,
                'stage' => null,
            ]);

            return;
        }

        $this->application->forceFill([
            'target' => ApplicationTarget::assister(),
            'status' => ApplicationStatus::review(),
            'stage' => ApplicationStage::applicationReview(),
            'submitted_to_assister_date' => Date::now()->toDateString(),
            'locked' => 1
        ])->save();
    }

    public function failed(string $salesforceObj = 'Lead'): void
    {
        if (in_array($salesforceObj, ['Lead', 'Opportunity'])) {
            $this->application->update([
                'status' => ApplicationStatus::draft(),
                'stage' => ApplicationStage::submissionToTargetFailed(),
            ]);
        }

        $this->application->assisterSubmissions()->active()->first()->update([
            'active' => 0,
        ]);
    }
}
