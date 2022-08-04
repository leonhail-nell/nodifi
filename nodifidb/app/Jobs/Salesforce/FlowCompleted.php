<?php

namespace App\Jobs\Salesforce;

use App\Http\Controllers\EmailController;
use App\Http\Controllers\SalesforceDataController;
use App\Nodifi\Mapping\Salesforce\FrontendSubmission;
use App\Nodifi\Services\MappingService;
use App\Traits\EmailData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Events\Application\Submitted as AppSubmitted;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class FlowCompleted implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels
    ,EmailData;

    public $application;
    public $flow;
    public $leads;
    public $assisterSub;
    public $auth;
    public $ip;
    public $client;
    public $externalData = [];
    public $salesforce;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($application, $flow, $auth = null, $ip = null, $client = null)
    {
        $this->application = $application;
        $this->flow = $flow;
        $this->auth = $auth;
        $this->ip = $ip;
        $this->client = $client;
        $this->leads = $this->application->leads;
        $this->assisterSub = $this->application->assisterSubmissions()->active()->first();
        $this->salesforce = App::make(SalesforceDataController::class);

    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        event(new AppSubmitted($this->application, $this->auth, ['ip' => $this->ip, 'flow' => $this->flow, 'client' => $this->client]));

        App::make(MappingService::class, [
            'data' => [$this->application, (Str::contains($this->flow->slug, 'flow-'))  ? ['1-1', '1-3', '1-4'] : ['1-1', '1-2']],
        ])->runProcess();
        

        [$leadDataJSON, $fileNoteBody, $finalJSONList] = $this->mappingResult($this->application->mappingResults()->get());

        Log::info('FlowCompleted', [
            'lead_data' => $leadDataJSON,
            'file_note_body' => $fileNoteBody,
            'final_json_list' => $finalJSONList,
        ]);

        try {

            $leadData = ['Lead_Data__c' => $leadDataJSON, 'Lead_Related_Data__c' => $finalJSONList];

            $leadDataJSON = json_decode($leadDataJSON, true);

            $sfLead = $this->salesforce->fetchLead($leadDataJSON);

            if (blank($sfLead)) {

                $sfLeadId = $this->createLeadToSalesforce($leadDataJSON, $leadData);

                $this->createFileNoteToSalesforce($sfLeadId, $fileNoteBody);

                $this->externalData = $this->assisterSub->external_data;

                $this->createFrontendSubmission();
                
            } else {

                $leadData['Id'] = $sfLead;

                Log::info('Lead Id found in Salesforce', [
                    'sf_lead_id' => data_get($leadData, 'Id'),
                ]);

                $opportunityID = $this->salesforce->fetchConvertedOpportunityId(data_get($leadData, 'Id'));

                if (!blank($opportunityID)) {
                    Log::error('Cannot update the lead. Lead already converted to an Opportunity. ', [
                        'opportunity_id' => $opportunityID,
                    ]);

                    return;
                }

                $this->updateLeadToSalesforce($leadDataJSON, $leadData);

                $this->externalData = $this->assisterSub->external_data;

                $this->updateFileNoteToSalesforce($leadData, $fileNoteBody);

                $this->createFrontendSubmission();
                
            }

        } catch (Throwable $e) {
            Log::error('Salesforce data push failed', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function createLeadToSalesforce($leadDataJSON, $leadData)
    {
        if (blank($leadDataJSON['LastName']) ) return;

        $sf_object_id = $this->salesforce->insertSalesforceObj('Lead', array_merge($leadDataJSON,$leadData), $this->application);

        if (is_array($sf_object_id)) $this->failed();

        Log::info('Created Lead Record in Salesforce. ', [
            'application_id' => $this->application->id,
            'sf_lead_id' => $sf_object_id,
        ]);

        $this->success($sf_object_id);

        return $sf_object_id;
    }

    private function createFileNoteToSalesforce($sfLeadId, $fileNoteBody)
    {
        if(!Str::contains($this->flow->slug, 'flow-')) return;

            $fileNoteData = [
                'Lead__c' => $sfLeadId,
                'Body__c' => "$fileNoteBody",
                'IsPublic__c' => true,
                'PathNotes__c' => true,
            ];

            $sf_file_note_id = $this->salesforce->insertSalesforceObj('File_Note__c', $fileNoteData, $this->application);

            if (!blank($sf_file_note_id)) {

                $this->assisterSub->update([
                    'external_data' => data_set($this->externalData, 'sf-file-note' , $sf_file_note_id) 
                ]);
                
                ]);
            }

            Log::info('Created File Note in Salesforce. ', [
                'application_id' => $this->application->id,
                'sf_file_note_id' => $sf_file_note_id,
            ]);
    }

    private function createFrontendSubmission()
    {
        $feSubmissionData = App::make(FrontendSubmission::class,[
                        'application' => $this->application, 
                        'leads' => $this->application->leads->first() ?? null,
                        'flow'  => $this->flow
                    ])->mapData();

        $sf_fe_submission_id = $this->salesforce->insertSalesforceObj('Frontend_Submission__c', $feSubmissionData, $this->application);

        if (!blank($sf_fe_submission_id)) {
            $this->assisterSub->update([
                'external_data' => data_set($this->externalData, 'sf-frontend-submission' , $sf_fe_submission_id) 
            ]);
            
            Log::info('Created FE Submission Record. ', [
                'application_id' => $this->application->id,
                'sf_frontend_submission' => $sf_fe_submission_id,
            ]);
        }
    }

    private function updateFileNoteToSalesforce($leadData, $fileNoteBody)
    {
        if(!Str::contains($this->flow->slug, 'flow-')) return;
        
        $sfFileNote = $this->salesforce->fetchFileNoteBody(data_get($leadData, 'Id'));

        $fileNoteData = [
            'Id' => $sfFileNote->Id,
            'Lead__c' => data_get($leadData, 'Id'),
            'Body__c' => ''.$fileNoteBody.'<hr><br>'.$sfFileNote->Body__c,
            'IsPublic__c' => true,
            'PathNotes__c' => true,
        ];

        $sf_file_note_id = $this->salesforce->updateSalesforceObj('File_Note__c', $fileNoteData, $this->application);

        if (!blank($sf_file_note_id) && !is_array($sf_file_note_id)) {

            $this->assisterSub->update([
                'external_data' => data_set($this->externalData, 'sf-file-note' , $sf_file_note_id) 
            ]);

            Log::info('Updated File Note in Salesforce.', [
                'application_id' => $this->application->id,
                'sf_file_note_id' => $sf_file_note_id,
            ]);
        }

        if( !Str::contains( strtolower( data_get($sf_file_note_id, 'message') ), 'data value too large')) return;

        $fileNoteData['Application_Id'] = $this->application->id;

        $emailData = [
            'to' =>  [
                config('mail.to.sales_support.0.address'),
                config('mail.to.salesforce_support.0.address'),
            ],
            'subject' => ucfirst(config('app.env')).' - File Note Error',
            'body' =>  $this->getErrorFileNoteBody((object) $fileNoteData),
            'template' => 'emails/templates/bits/error-file-note',
        ];

        App::make(EmailController::class, [
            'data' => (object) $emailData
        ])->sendMail();

        Log::info('File note error sent', [
            'subject' => $subject,
            'sales_support' => config('mail.to.sales_support.0.address'),
            'salesforce_support' => config('mail.to.salesforce_support.0.address'),
        ]);
    }

    private function updateLeadToSalesforce($leadDataJSON, $leadData)
    {
        $leadDataJSON = Arr::except($leadDataJSON, ['Stage_c', 'Status']);

        if (is_null(data_get($leadData, 'Id'))) $this->failed();
        
        $this->salesforce->updateSalesforceObj('Lead', array_merge($leadDataJSON,$leadData), $this->application);

        $this->success(data_get($leadData, 'Id'));

        Log::info('Updated Lead Record. ', [
            'application_id' => $this->application->id,
            'sf_lead_id' => data_get($leadData, 'Id'),
        ]);

    }

    private function mappingResult($mappingResults)
    {
        foreach ($mappingResults as $result) {

            if ($result->mapping_id == '1-1') {
                $leadDataJSON = $result->output;
            }

            if ($result->mapping_id == '1-4') {
                $fileNoteBody = $result->output;
            }

            if ($result->mapping_id == '1-3' || $result->mapping_id == '1-2') {
                $finalJSONList = $result->output;
            }
        }

        return [$leadDataJSON, $fileNoteBody ?? null, $finalJSONList];
    }

    public function success(string $sfObjectId)
    {
        $this->externalData = [
            'sf-lead' => $sfObjectId, 
            'sf-application-number' => $this->salesforce->fetchLeadEnquiryNumber($sfObjectId)
        ];

        $this->assisterSub->update([
            'external_reference' => $sfObjectId, 
            'external_data' => $this->externalData
        ]);

        $this->application->update([
            'status' => ApplicationStatus::review()->value,
            'stage' => ApplicationStage::applicationReview()->value
        ]);
    }

    public function failed(): void
    {
        $this->application->update([
            'status' => ApplicationStatus::draft()->value,
            'stage' => ApplicationStage::submissionToTargetFailed()->value
        ]);

        $this->application->assisterSubmissions()->active()->first()->update([
            'active' => 0
        ]);

        throw new RuntimeException(
            "Failed to submit application"
        );
    }
}
