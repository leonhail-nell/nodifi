<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\SalesforceDataController;

class SalesforceFlowCompleted implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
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
        echo "Start: Lead creation... </br>\n";
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {

        $application = $this->application;
        $this->sub = $application->sub;

        $meta_data = $application->meta_data != null ? json_decode($application->meta_data, TRUE) : null;
        $meta_decode = json_decode($meta_data, TRUE);
        $this->unbounce = $meta_decode['source'] ?? null;
        $this->leads = $this->application->leads;

        $mappingResults = $this->application->mappingResults()->get();
        $application_id = (strpos($this->flow->slug, 'flow-5') !== false) ? $this->application->id : null;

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
            
            if(empty($lead)){
                
                $sf_object_id = $salesforce->insertSalesforceObj('Lead', $leadDataJSON += $leadData, $application_id);
                Log::info('Created Lead Record. Application ID: ' . $this->application->id . ', SF Object ID: ' . $sf_object_id);

                // $sf_object_id = "00Q2O000001TChQUAW";

                if ($sf_object_id) {

                    $feSubmissionData = $this->getFrontendSubmissionMapping($sf_object_id);
                    $sf_fe_submission_id  = $salesforce->insertSalesforceObj('Frontend_Submission__c', $feSubmissionData, $application_id);
                    Log::info('Created FE Submission Record. Application ID: ' . $this->application->id . ', SF Object ID: ' . $sf_fe_submission_id);

                }

                if(strpos($this->flow->slug, 'flow-5') !== false){
                    
                    $fileNoteData = [
                        "Lead__c"          => $sf_object_id,
                        "Body__c"          => "$fileNoteBody",
                        "IsPublic__c"      => true,
                        "PathNotes__c"     => true,
                    ];
                    
                    $sf_file_note_id  = $salesforce->insertSalesforceObj('File_Note__c', $fileNoteData, $application_id);
                    Log::info('Created File Note in Salesforce. Application ID: ' . $this->application->id . ', SF Object ID: ' . $sf_file_note_id);
                }

                $this->sub->sf_lead_id = $sf_object_id;
                $this->sub->save();
                Log::info('Updated Sub Record. Subs ID: ' . $this->sub->id.', SF Object ID: '.$sf_object_id);
                
                echo "SF Object ID: ".$sf_object_id."</br>\n";
                echo "Job has been dispatched. </br>\n";
                
            } else {
                
                Log::error('Leads already exist in Salesforce. '.$lead);
                
            }
            
        } catch (\Throwable $ex) {
            
            Log::error($ex);
            $path = explode('/', $ex->getFile());
            $message = 'Error: "' . $ex->getMessage() . ' (' . end($path) . ':' . $ex->getLine() . ')". Please contact support.';
            
        }
        
    }

    public function getFrontendSubmissionMapping($sf_object_id)
    {

        date_default_timezone_set('Australia/Adelaide');
        $created_at =  (!empty($this->application->getCreatedAttribute())) ? date('Y-m-d\TH:i:sP', strtotime($this->application->getCreatedAttribute())) : null;
        $updated_at =  (!empty($this->application->getUpdatedAttribute())) ? date('Y-m-d\TH:i:sP', strtotime($this->application->getUpdatedAttribute())) : null;

        return [
            "Channel__c"                =>      Helpers::getChannel(),
            "FE_Integration_Error__c"   =>      empty($sf_object_id) ? true : false,
            "GUID__c"                   =>      $this->application->guid,
            "IP_Address__c"             =>      $this->unbounce['ip-address'] ?? null,
            "FB_Utm_Campaign__c"        =>      $this->unbounce['utm-campaign'] ?? null,
            "FB_Utm_Content__c"         =>      $this->unbounce['utm-content'] ?? null,
            "FB_Utm_Medium__c"          =>      $this->unbounce['utm-medium'] ?? null,
            "FB_Utm_Source__c"          =>      $this->unbounce['utm-source'] ?? null,
            "FE_Cookie_User_Id__c"      =>      $this->unbounce['cookie-user_id'] ?? null,
            "FE_Form__c"                =>      $this->unbounce['form'] ?? null,
            "FE_Form_Location__c"       =>      $this->unbounce['form-location'] ?? null,
            "FE_GCLID__c"               =>      $this->unbounce['gclid'] ?? null,
            "IP_Address__c"             =>      $this->unbounce['ip_address'] ?? null,
            "Frontend_Record_ID__c"     =>      $this->application->id,
            "Frontend_Created_At__c"    =>      $created_at ?? null,
            "Frontend_Updated_At__c"    =>      $updated_at ?? null,
            "Lead__c"                   =>      $sf_object_id ?? null,
            "OwnerId"                   =>      "0056F000005zVKZQA2",
            "RecordTypeId"              =>      "0126F000000vOIVQA2",
            "Lead_Form_Name__c"         =>      $this->leads[0]->form ?? null,
            "Lead_Form_Version__c"      =>      $this->leads[0]->form_version ?? null,
            "NV2_User_ID__c"            =>      (!empty(Auth::user())) ? Auth::user()->id : null,
            "NV2_Application_ID__c"     =>      $this->application->id,
            "NV2_Flow_ID__c"            =>      $this->flow->id,
            "NV2_Flow_Name__c"          =>      $this->flow->slug,
            "NV2_Flow_Description__c"   =>      $this->flow->description,
            "NV2_Sub_ID__c"             =>      $this->sub->id,
        ];

    }
}
