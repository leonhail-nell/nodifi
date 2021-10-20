<?php

namespace App\Jobs\Salesforce;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use Illuminate\Support\Facades\Auth;
use App\Nodifi\Mapping\Salesforce\FrontendSubmission;
use App\Nodifi\Services\MappingService;

use App\Http\Controllers\SalesforceDataController;
use App\Traits\EmailData;
use App\Http\Controllers\EmailController;

class FlowCompleted implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels
    ,EmailData;

    protected $application, $flow, $unbounce, $sub, $leads;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($application,$flow)
    {
        $this->application = $application;
        $this->flow = $flow;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {

        $application = $this->application;

        $this->leads = $this->application->leads;

        /*
        * Upsert the subs resource
        */

        $calculations = $application->calculation;

        // * Commenting this as subs is created in POST application
        /*$application->sub()->updateOrCreate(
            [
                'application_id'   => $application->id,
                'application_type' => $calculations->application_type,
                'status'           => "New",
                'stage'            => "Open",
            ]
        );*/

        $this->sub = $application->sub;

        $mapping_ids = (strpos($this->flow->slug, 'flow-') !== false) ? ['1-1', '1-3', '1-4'] : ['1-1', '1-2'];
        $mappinggService = new MappingService([$application, $mapping_ids]);
        $mappinggService->runProcess();

        $mappingResults = $this->application->mappingResults()->get();
        // $application_id = (strpos($this->flow->slug, 'flow-') !== false) ? $this->application->id : null;

        foreach ($mappingResults as $result) {
            if($result->mapping_id == "1-1"){
                $leadDataJSON = $result->output;
            }

            if($result->mapping_id == "1-4"){
                $fileNoteBody = $result->output;
            }

            if($result->mapping_id == "1-3" || $result->mapping_id == "1-2"){
                $finalJSONList = $result->output;
            }
        }

        try{

            $leadData = [

                'Lead_Data__c'         =>   $leadDataJSON,
                'Lead_Related_Data__c' =>   $finalJSONList,

            ];

            $leadDataJSON = json_decode($leadDataJSON,true);

            $salesforce = new SalesforceDataController();
            $lead = $salesforce->fetchLead($leadDataJSON);

            if(empty($lead) && empty($this->sub->sf_lead)){

                // * Insert Lead -------------------------------------------------------------------------------------------------------------------

                $sf_object_id = $salesforce->insertSalesforceObj('Lead', $leadDataJSON += $leadData, $this->application->id);
                Log::info('Created Lead Record. Application ID: ' . $this->application->id . ', SF Object ID: ' . $sf_object_id);

                // $sf_object_id = "00Q2O000001TeSrUAK";

                if ($sf_object_id) {

                    $this->sub->application_number = $salesforce->fetchLeadEnquiryNumber($sf_object_id);
                    $this->sub->sf_lead = $sf_object_id;
                    $this->sub->save();

                    Log::info('Updated Sub Record. Subs ID: ' . $this->sub->id . ', SF Object ID: ' . $sf_object_id);

                }

                if(strpos($this->flow->slug, 'flow-') !== false){

                    $fileNoteData = [
                        "Lead__c"          => $sf_object_id,
                        "Body__c"          => "$fileNoteBody",
                        "IsPublic__c"      => true,
                        "PathNotes__c"     => true,
                    ];

                    $sf_file_note_id  = $salesforce->insertSalesforceObj('File_Note__c', $fileNoteData, $this->application->id);
                    Log::info('Created File Note in Salesforce. Application ID: ' . $this->application->id . ', SF Object ID: ' . $sf_file_note_id);
                }
                
            } else {
                
                $opportunityID = $salesforce->fetchConvertedOpportunityId($lead);
                
                if(empty($opportunityID)){
                    
                    unset($leadDataJSON['Stage__c']);
                    unset($leadDataJSON['Status']);
                    
                    // * Update Lead -------------------------------------------------------------------------------------------------------------------
                    
                    if(empty($lead)){
                        
                        if(!empty($this->sub->sf_lead)){
                            $leadData['Id'] = $this->sub->sf_lead;
                        } else {
                            Log::error('Cannot update the lead. No Lead ID found. Lead Id: ' . $this->leads->first()->id);
                        }
                        
                    } else {
                        $this->sub->application_number = $salesforce->fetchLeadEnquiryNumber($lead);
                        $this->sub->sf_lead = $lead;
                        $this->sub->save();

                        Log::info('Updated Sub Record. Subs ID: ' . $this->sub->id . ', SF Object ID: ' . $lead);
                        
                        $leadData['Id'] = $lead;
                    }
                    
                    $lead_id = $salesforce->updateSalesforceObj('Lead', $leadDataJSON += $leadData, $this->application->id);
                    Log::info('Updated Lead Record. Application ID: ' . $this->application->id . ', SF Object ID: ' . $lead_id);
                    
                    // * Update FileNote -------------------------------------------------------------------------------------------------------------------
                    if(strpos($this->flow->slug, 'flow-') !== false){
                        
                        $sfFileNote = $salesforce->fetchFileNoteBody($leadData['Id']);
                        
                        $sfFileNoteId = $sfFileNote->Id;
                        $sfFileNoteBody = $sfFileNote->Body__c;

                        $fileNoteData = [
                            "Id"               => $sfFileNoteId,
                            "Lead__c"          => $leadData['Id'],
                            "Body__c"          => "".$fileNoteBody."<hr><br>".$sfFileNoteBody,
                            "IsPublic__c"      => true,
                            "PathNotes__c"     => true,
                        ];
    
                        $sf_file_note_id  = $salesforce->updateSalesforceObj('File_Note__c', $fileNoteData, $this->application->id);

                        // $sf_file_note_id = [
                        //     'message' => 'Error. Data value too large'
                        // ];
                        
                        if(is_array($sf_file_note_id)){
                            
                            $error_message = strtolower($sf_file_note_id['message']);
                            
                            if (strpos($error_message, 'data value too large') !== false) {
                                
                                $to = [
                                    config('mail.to.sales_support')[0]['address'],
                                    config('mail.to.salesforce_support')[0]['address']
                                ];
                                
                                $fileNoteData['Application_Id'] = $this->application->id;
                                
                                $env = ucfirst(config('app.env'));
                                
                                $emailData = [
                                    'to' => $to,
                                    'subject' => $env." - File Note Error",
                                    'body' =>  $this->getErrorFileNoteBody((object) $fileNoteData),
                                    'template' => 'emails/templates/bits/error-file-note'
                                ];
                                
                                $email = new EmailController((object) $emailData);
                                $email->sendMail();
                                
                                Log::info("Email sent with subject: ".$env." - File Note Error. Sent To: ", [$to]);
                                
                            }
                            
                        } else {
                            Log::info('Updated File Note in Salesforce. Application ID: ' . $this->application->id . ', SF Object ID: ' . $sf_file_note_id);
                        }
                        
                        
                    }
                    
                } else {
                    
                    Log::error('Cannot update the lead. Lead already converted to an Opportunity. '.$opportunityID);
                    
                }
                
                
            }
            
            // * Insert Frontend Submission -------------------------------------------------------------------------------------------------------------------
            $leads = !empty($this->leads->first()) ? $this->leads->first() : null;
            $feSubmission = new FrontendSubmission($this->application, $leads, $this->flow);
            $feSubmissionData = $feSubmission->mapData();
            $sf_fe_submission_id  = $salesforce->insertSalesforceObj('Frontend_Submission__c', $feSubmissionData, $this->application->id);
            Log::info('Created FE Submission Record. Application ID: ' . $this->application->id . ', SF Object ID: ' . $sf_fe_submission_id);

        } catch (\Throwable $ex) {

            Log::error($ex);
            $path = explode('/', $ex->getFile());
            $message = 'Error: "' . $ex->getMessage() . ' (' . end($path) . ':' . $ex->getLine() . ')". Please contact support.';

        }

    }
}
