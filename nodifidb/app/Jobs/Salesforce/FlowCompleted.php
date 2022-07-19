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

class FlowCompleted implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels
    ,EmailData;

    public $application;
    public $flow;
    public $unbounce;
    public $sub;
    public $leads;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($application, $flow, $auth = null, $ip = null)
    {
        $this->application = $application;
        $this->flow = $flow;
        $this->auth = $auth;
        $this->ip = $ip;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $application = $this->application;

        $this->leads = $application->leads;
    
        $assisterSub = $application->assisterSubmissions()->where('active', 1)->first();
        $externalData = [];

        event(new AppSubmitted($application, $this->auth, ['ip' => $this->ip, 'flow' => $this->flow]));

        $mapping_ids = (strpos($this->flow->slug, 'flow-') !== false) ? ['1-1', '1-3', '1-4'] : ['1-1', '1-2'];
        $mappinggService = new MappingService([$application, $mapping_ids]);
        $mappinggService->runProcess();

        $mappingResults = $this->application->mappingResults()->get();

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

        try {

            $leadData = ['Lead_Data__c' =>  $leadDataJSON,'Lead_Related_Data__c' => $finalJSONList];

            $leadDataJSON = json_decode($leadDataJSON, true);

            $salesforce = new SalesforceDataController();
            $lead = $salesforce->fetchLead($leadDataJSON);

            if (empty($lead) && empty($assisterSub->external_reference)) {

                $this->createLeadToSalesforce($application, $salesforce, $leadDataJSON, $leadData, $assisterSub, $fileNoteBody);
                
            } else {

                $opportunityID = $salesforce->fetchConvertedOpportunityId($lead);

                if (!blank($opportunityID)) {
                   Log::error('Cannot update the lead. Lead already converted to an Opportunity. ', ['opportunity_id' => $opportunityID]);
                   return;
                }

                $this->updateLeadToSalesforce($application, $salesforce, $leadDataJSON, $leadData, $assisterSub, $fileNoteBody);
                
            }

            // * Insert Frontend Submission -------------------------------------------------------------------------------------------------------------------
            $leads = ! empty($this->leads->first()) ? $this->leads->first() : null;
            $feSubmission = new FrontendSubmission($this->application, $leads, $this->flow);
            $feSubmissionData = $feSubmission->mapData();
            $sf_fe_submission_id = $salesforce->insertSalesforceObj('Frontend_Submission__c', $feSubmissionData, $application);

            if (!blank($sf_fe_submission_id)) {
               $assisterSub->update(['external_data' =>  array_push($externalData, ['sf-frontend-submission' => $sf_fe_submission_id])]);
                Log::info('Created FE Submission Record. ', ['application_id' => $this->application->id , 'sf_fe_submission_id' => $sf_fe_submission_id]);
            }

        } catch (\Throwable $e) {

            Log::error($e->getMessage());

        }
    }


    private function createLeadToSalesforce($application, $salesforce, $leadDataJSON, $leadData, $assisterSub, $fileNoteBody)
    {
        //* Customer shoud have at least LastName and Mobile or Email
        if ($leadDataJSON['LastName'] != null && ($leadDataJSON['MobilePhone'] != null || $leadDataJSON['Email'] != null)) {

            $sf_object_id = $salesforce->insertSalesforceObj('Lead', $leadDataJSON += $leadData, $application);
            Log::info('Created Lead Record. ', ['application_id' => $application->id, 'sf_lead_id' => $sf_object_id]);

        }

        if (!is_null($sf_object_id)) {

            $externalData = ['sf-lead' => $sf_object_id, 'sf-application-number' => $salesforce->fetchLeadEnquiryNumber($sf_object_id)];

            $assisterSub->update(['external_reference' => $sf_object_id, 'external_data' => $externalData ]);

            Log::info('Updated Sub Record. Subs ID: '.$assisterSub->id.', SF Object ID: '.$sf_object_id);

            if (strpos($this->flow->slug, 'flow-') !== false) {

                $fileNoteData = [
                    'Lead__c' => $sf_object_id,
                    'Body__c' => "$fileNoteBody",
                    'IsPublic__c' => true,
                    'PathNotes__c' => true,
                ];

                $sf_file_note_id = $salesforce->insertSalesforceObj('File_Note__c', $fileNoteData, $application);
                if (!blank($sf_file_note_id)) {
                    $assisterSub->update(['external_data' =>  array_push($externalData, ['sf-file-note' => $sf_file_note_id])]);
                }
                Log::info('Created File Note in Salesforce. ', ['application_id' => $application->id, 'sf_file_note_id' => $sf_file_note_id]);
            }
        }

    }

    private function updateLeadToSalesforce($application, $salesforce, $leadDataJSON, $leadData, $assisterSub, $fileNoteBody)
    {
        unset($leadDataJSON['Stage__c']);
        unset($leadDataJSON['Status']);

        // * Update Lead -------------------------------------------------------------------------------------------------------------------
        $leadData['Id'] = $assisterSub->external_reference;
        
        $lead_id = $salesforce->updateSalesforceObj('Lead', $leadDataJSON += $leadData, $application);
        Log::info('Updated Lead Record. ', ['application_id' => $application->id, 'sf_lead_id' => $lead_id]);

        // * Update FileNote -------------------------------------------------------------------------------------------------------------------
        if (strpos($this->flow->slug, 'flow-') !== false) {
            
            $sfFileNote = $salesforce->fetchFileNoteBody($leadData['Id']);

            $sfFileNoteId = $sfFileNote->Id;
            $sfFileNoteBody = $sfFileNote->Body__c;

            $fileNoteData = [
                'Id'               => $sfFileNoteId,
                'Lead__c'          => $leadData['Id'],
                'Body__c'          => ''.$fileNoteBody.'<hr><br>'.$sfFileNoteBody,
                'IsPublic__c'      => true,
                'PathNotes__c'     => true,
            ];

            $sf_file_note_id = $salesforce->updateSalesforceObj('File_Note__c', $fileNoteData, $application);

            if (is_array($sf_file_note_id)) {
                $error_message = strtolower($sf_file_note_id['message']);

                if (strpos($error_message, 'data value too large') !== false) {
                    $to = [
                        config('mail.to.sales_support')[0]['address'],
                        config('mail.to.salesforce_support')[0]['address'],
                    ];

                    $fileNoteData['Application_Id'] = $this->application->id;

                    $emailData = [
                        'to' => $to,
                        'subject' => ucfirst(config('app.env')).' - File Note Error',
                        'body' =>  $this->getErrorFileNoteBody((object) $fileNoteData),
                        'template' => 'emails/templates/bits/error-file-note',
                    ];

                    $email = new EmailController((object) $emailData);
                    $email->sendMail();

                    Log::info('Email sent with subject: '.ucfirst(config('app.env')).' - File Note Error. Sent To: ', [$to]);
                }
            } else {
                Log::info('Updated File Note in Salesforce.', ['application_id' => $application->id, 'sf_file_note_id' => $sf_file_note_id]);
            }
        }
    }
}
