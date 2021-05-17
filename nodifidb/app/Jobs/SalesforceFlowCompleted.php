<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

use App\Http\Controllers\SalesforceDataController;

class SalesforceFlowCompleted implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    protected $application, $flow;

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
        
        $mappingResults = $this->application->mappingResults()->get();
        $application_id = (strpos($this->flow, 'flow-5') !== false) ? $this->application->id : null;
        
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
                Log::info('Created Lead in Salesforce ' . $sf_object_id);
                
                if(strpos($this->flow, 'flow-5') !== false){
                    
                    $fileNoteData = [
                        "Lead__c"          => $sf_object_id,
                        "Body__c"          => "$fileNoteBody",
                        "IsPublic__c"      => true,
                        "PathNotes__c"     => true,
                    ];
                    
                    $sf_file_note_id  = $salesforce->insertSalesforceObj('File_Note__c', $fileNoteData, $application_id);
                    Log::info('Created File Note in Salesforce ' . $sf_file_note_id);
                }

                $subs = $this->application->sub()->first();
                $subs->sf_object_id = $sf_object_id;
                $subs->save();
                Log::info('Created Sub Record. Subs ID: ' . $subs->id.', SF Object ID: '.$sf_object_id);
                
                echo "SF Object ID: ".$sf_object_id."</br>\n";
                echo "Job has been dispatched. </br>\n";
                
            } else {
                
                Log::error('Leads already exist in Salesforce. '.$lead[0]->Id);
                
            }
            
        } catch (\Throwable $ex) {
            
            Log::error($ex);
            $path = explode('/', $ex->getFile());
            $message = 'Error: "' . $ex->getMessage() . ' (' . end($path) . ':' . $ex->getLine() . ')". Please contact support.';
            
        }
        
    }
}
