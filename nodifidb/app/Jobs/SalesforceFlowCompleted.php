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
    
    protected $application;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($application)
    {
        $this->application = $application;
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
        
        foreach ($mappingResults as $result) {
            if($result->mapping_id == "1-4" || $result->mapping_id == "1-1"){
                $leadDataJSON = $result->output;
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
            $sf_object_id = $salesforce->insertSalesforceObj('Lead', $leadDataJSON += $leadData, null);
            
            Log::info('Created Record in Salesforce ' . $sf_object_id);

           /* $subs = $this->application->sub()->first();
            $subs->sf_object_id = $sf_object_id;
            $subs->save(); */
            
            echo "SF Object ID: ".$sf_object_id."</br>\n";
            echo "Job has been dispatched. </br>\n";
            
        } catch (\Throwable $ex) {
            
            Log::error($ex);
            $path = explode('/', $ex->getFile());
            $message = 'Error: "' . $ex->getMessage() . ' (' . end($path) . ':' . $ex->getLine() . ')". Please contact support.';
            
        }
        
    }
}
