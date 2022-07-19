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
    public $leads;
    public $assisterSub;
    public $auth;
    public $ip;
    public $externalData = [];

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
        $this->leads = $this->application->leads;
        $this->assisterSub = $this->application->assisterSubmissions()->where('active', 1)->first();
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        event(new AppSubmitted($this->application, $this->auth, ['ip' => $this->ip, 'flow' => $this->flow]));

        $mapping_ids = (strpos($this->flow->slug, 'flow-') !== false) ? ['1-1', '1-3', '1-4'] : ['1-1', '1-2'];
        $mappinggService = new MappingService([$this->application, $mapping_ids]);
        $mappinggService->runProcess();

        list($leadDataJSON, $fileNoteBody, $finalJSONList) = $this->mappingResult($this->application->mappingResults()->get());

        try {

            $leadData = ['Lead_Data__c' => $leadDataJSON, 'Lead_Related_Data__c' => $finalJSONList];

            $leadDataJSON = json_decode($leadDataJSON, true);

            $salesforce = new SalesforceDataController();
            $lead = $salesforce->fetchLead($leadDataJSON);

            if (blank($lead) || blank($this->assisterSub->external_reference)) {

                $sfLeadId = $this->createLeadToSalesforce($salesforce, $leadDataJSON, $leadData);

                $this->createFileNoteToSalesforce($salesforce, $sfLeadId, $fileNoteBody);

                $this->createFrontendSubmission($salesforce);
                
            } else {

                $opportunityID = $salesforce->fetchConvertedOpportunityId($lead);

                if (!blank($opportunityID)) {
                   Log::error('Cannot update the lead. Lead already converted to an Opportunity. ', ['opportunity_id' => $opportunityID]);
                   return;
                }

                $this->updateLeadToSalesforce($salesforce, $leadDataJSON, $leadData, $this->assisterSub);

                $this->updateFileNoteToSalesforce($salesforce, $leadData, $fileNoteBody);

                //* what will happen to tick n flick full appplication? ask dave tomorrow

                $this->createFrontendSubmission($salesforce);
                
            }

        } catch (\Throwable $e) {

            Log::error('Salesforce data push failed. ' . $e->getMessage());

        }
    }

    private function createLeadToSalesforce($salesforce, $leadDataJSON, $leadData)
    {
        if (blank($leadDataJSON['LastName']) ) return;

        $sf_object_id = $salesforce->insertSalesforceObj('Lead', array_merge($leadDataJSON,$leadData), $this->application);

        if (is_null($sf_object_id)) return;

        Log::info('Created Lead Record in Salesforce. ', ['application_id' => $this->application->id, 'sf_lead_id' => $sf_object_id]);

        $this->externalData = ['sf-lead' => $sf_object_id, 'sf-application-number' => $salesforce->fetchLeadEnquiryNumber($sf_object_id)];

        $this->assisterSub->update(['external_reference' => $sf_object_id, 'external_data' => $this->externalData ]);

        $this->application->update(['status' => 'Review', 'stage' => 'Application Review']);

        return $sf_object_id;
    }

    private function createFileNoteToSalesforce($salesforce, $sfLeadId, $fileNoteBody)
    {
        if (strpos($this->flow->slug, 'flow-') !== false) {

            $fileNoteData = [
                'Lead__c' => $sfLeadId,
                'Body__c' => "$fileNoteBody",
                'IsPublic__c' => true,
                'PathNotes__c' => true,
            ];

            $sf_file_note_id = $salesforce->insertSalesforceObj('File_Note__c', $fileNoteData, $this->application);

            if (!blank($sf_file_note_id)) {
                $this->externalData['sf-file-note'] = $sf_file_note_id;
                $this->assisterSub->update(['external_data' => $this->externalData]);
                Log::info('Created File Note in Salesforce. ', ['application_id' => $this->application->id, 'sf_file_note_id' => $sf_file_note_id]);
            }
        }
    }

    private function createFrontendSubmission($salesforce)
    {
        $feSubmission = new FrontendSubmission($this->application,  $this->application->leads->first() ?? null, $this->flow);
        $sf_fe_submission_id = $salesforce->insertSalesforceObj('Frontend_Submission__c', $feSubmission->mapData(), $this->application);

        if (!blank($sf_fe_submission_id)) {
            $this->externalData = $this->assisterSub->external_data;
            $this->externalData['sf-frontend-submission'] = $sf_fe_submission_id;
            $this->assisterSub->update(['external_data' => $this->externalData]);
            Log::info('Created FE Submission Record. ', ['application_id' => $this->application->id , 'sf_frontend_submission' => $sf_fe_submission_id]);
        }
    }

    private function updateFileNoteToSalesforce($salesforce, $leadData, $fileNoteBody)
    {
        if (strpos($this->flow->slug, 'flow-') !== false) {
            
            $sfFileNote = $salesforce->fetchFileNoteBody($leadData['Id']);

            $sfFileNoteId = $sfFileNote->Id;
            $sfFileNoteBody = $sfFileNote->Body__c;

            $fileNoteData = [
                'Id' => $sfFileNoteId,
                'Lead__c' => $leadData['Id'],
                'Body__c' => ''.$fileNoteBody.'<hr><br>'.$sfFileNoteBody,
                'IsPublic__c' => true,
                'PathNotes__c' => true,
            ];

            $sf_file_note_id = $salesforce->updateSalesforceObj('File_Note__c', $fileNoteData, $this->application);
            Log::info('Updated File Note in Salesforce.', ['application_id' => $this->application->id, 'sf_file_note_id' => $sf_file_note_id]);

            if (!is_array($sf_file_note_id)) return;

            $error_message = strtolower($sf_file_note_id['message']);

            if (strpos($error_message, 'data value too large') !== false) {

                $fileNoteData['Application_Id'] = $this->application->id;

                $emailData = [
                    'to' =>  [
                        config('mail.to.sales_support')[0]['address'],
                        config('mail.to.salesforce_support')[0]['address'],
                    ],
                    'subject' => ucfirst(config('app.env')).' - File Note Error',
                    'body' =>  $this->getErrorFileNoteBody((object) $fileNoteData),
                    'template' => 'emails/templates/bits/error-file-note',
                ];

                $email = new EmailController((object) $emailData);
                $email->sendMail();

                Log::info('Email sent with subject: '.ucfirst(config('app.env')).' - File Note Error. Sent To: ',  [
                    config('mail.to.sales_support')[0]['address'],
                    config('mail.to.salesforce_support')[0]['address'],
                ]);
            }  
        }

    }

    private function updateLeadToSalesforce($salesforce, $leadDataJSON, $leadData, $assisterSub)
    {
        unset($leadDataJSON['Stage__c']);
        unset($leadDataJSON['Status']);

        $leadData['Id'] = $assisterSub->external_reference;
        
        $lead_id = $salesforce->updateSalesforceObj('Lead', array_merge($leadDataJSON,$leadData), $this->application);
        Log::info('Updated Lead Record. ', ['application_id' => $this->application->id, 'sf_lead_id' => $lead_id]);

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
}
