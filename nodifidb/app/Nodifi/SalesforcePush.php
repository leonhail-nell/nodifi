<?php

namespace App\Nodifi;

use App\Http\Controllers\SalesforceDataController;
use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Models\Application\AssisterSubmission;
use App\Models\Application\Lead;
use App\Models\Flex\Flow;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\Assister as AssisterSlug;
use App\Nodifi\Mapping\Salesforce\FrontendSubmission;
use App\Traits\EmailData;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;

abstract class SalesforcePush
{
    use EmailData;

    public ?Application $application;

    public ?Flow $flow;

    public ?Lead $lead;

    public AssisterSlug $assister;

    public $levin;

    public $partition;

    public $channel;

    public $assisterSub;

    public $salesforce;

    public $auth;

    public $ip;

    public $client;

    public function __construct(?Application $application, ?Lead $lead = null, AssisterSlug $assister, ?Flow $flow = null, $auth = null, $ip = null, $client = null)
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
            $this->failed('Create Lead Salesforce Data Error');

            return;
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
            $this->failed('Create Salesforce Data Error');

            return;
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
            $this->failed('Update Salesforce Data Error');

            return;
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

            $this->failed('Update Lead Record Error');

            return;
        }

        $leadDataJSON = Arr::except($leadDataJSON, ['Stage_c', 'Status']);

        if (is_null(data_get($leadData, 'Id'))) {
            $this->failed('Update Lead Salesforce Data Error');

            return;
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
            $this->failed('Create FE Submission Record Error');

            return;
        }

        $feSubmissionData = App::make(FrontendSubmission::class, [
            'application' => $this->application,
            'assisterSub' => $this->assisterSub,
            'lead' => $this->lead ?? null,
            'flow' => $this->flow ?? null,

        ])->mapData();

        if (blank($feSubmissionData)) {
            $this->failed('Create FE Submission Record Error');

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

    private function getSFApplicationNumber(string $sfObjectId, string $salesforceObj = 'Lead'): string
    {
        switch ($salesforceObj) {
        case 'Opportunity':
            return $this->salesforce->fetchOppNumber($sfObjectId);
        case 'Case':
            return $this->salesforce->fetchCaseApplicationNumber($sfObjectId);
        default:
            return $this->salesforce->fetchLeadEnquiryNumber($sfObjectId);
       }
    }

    public function success(string $sfObjectId, string $salesforceObj = 'Lead')
    {
        $this->assisterSub->update([
            'external_reference' => $sfObjectId,
            'external_data' => [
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
            'locked' => 1,
        ])->save();
    }

    public function failed(string $reason = null, string $salesforceObj = 'Lead'): void
    {
        if (in_array($salesforceObj, ['Lead', 'Opportunity'])) {
            $this->application->update([
                'status' => ApplicationStatus::draft(),
                'stage' => ApplicationStage::submissionToTargetFailed(),
            ]);
        }

        $this->assisterSub->update([
            'active' => 0,
        ]);

        if (! app()->isLocal()) {
            $this->salesforce->sendEmailSFError([
                'record' => $this->application->id,
                'message' => $reason,
                'objectAPI' => $salesforceObj,
            ], 'Push');
        }
    }

    public function createFileNote($sfLeadId, $fileNoteBody)
    {
        if (blank($fileNoteBody)) {
            return;
        }

        $sf_file_note_id = $this->salesforce->insertSalesforceObj('File_Note__c', [
            'Lead__c' => $sfLeadId,
            'Body__c' => "$fileNoteBody",
            'IsPublic__c' => true,
            'PathNotes__c' => true,
        ], $this->application);

        if (! blank($sf_file_note_id)) {
            $externalData = ['external_data' => [
                'sf-file-note' => $sf_file_note_id,
            ]];

            if (App::runningUnitTests()) {
                $externalData['external_data']['filenote'] = $fileNoteBody;
            }

            $this->assisterSub->refresh()->update(
                $externalData
            );

            Log::info('Created File Note in Salesforce. ', [
                'application_id' => $this->application->id,
                'sf_file_note_id' => $sf_file_note_id,
            ]);
        }
    }
}
