<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use App\Events\FlowStatus\Completed as FlowStatusCompleted;
use App\Events\FileNote\Created as FileNoteCreated;
use App\Http\Controllers\SalesforceDataController;
use Illuminate\Support\Facades\Log;
use App\Jobs\Jitterbit\JitterbitFlowCompleted;
use App\Jobs\SalesforceFlowCompleted;
use App\Nodifi\Services\MappingService;
use Config;
use App\Models\Application\Sub;

class SalesforceEventSubscriber implements ShouldQueue
{

    /**
     * Handle application submitted events.
     */
    public function sendFlowCompletedToSalesforce($event)
    {
        $flowStatus = $event->flowStatus;
        $flow = $flowStatus->flow;

        if ($flow->tags()->where('name', 'invite')->exists()) return;

        $flow = $flowStatus->flow;
        $application = $flowStatus->application;

        Log::info('LISTEN sendFlowCompletedToSalesforce ', ['application : ' . $application->id, 'flow : ' . $flow->slug]);

        $mapping_ids = (strpos($flow->slug, 'flow-5') !== false) ? ['1-1','1-3','1-4'] : ['1-1','1-2'];
        $mappinggService = new MappingService([$application,$mapping_ids]);
        $mappinggService->runProcess();

        /*
        * Temporary Upsert the subs resource here
        */

        $calculations = $application->calculation;

        $application->sub()->updateOrCreate(
            [
                'application_id'   => $application->id,
                'application_type' => $calculations->application_type,
                'status'           => "New",
                'stage'            => "Open",
            ]
        );


        if(Config::get('app.processing_platform') == 'salesforce'){
            dispatch(new SalesforceFlowCompleted($application,$flow->slug));
        } else {
            dispatch(new JitterbitFlowCompleted($application->id));
        }

    }

    public function sendLeadCreatedToSalesforce($event)
    {
        //dispatch jitterbit lead created

    }

    public function sendFileNoteToSalesforce($event) {

        $fileNote = $event->fileNote;

        $application = $fileNote->application;

        $objectId = $application->sub->sf_object_id;
        // $objectId = '00Q2O000001TChQUAW';

        $fileNoteData = [
            "Lead__c"          => $objectId,
            "Body__c"          => $fileNote->sf_comment_body,
            "IsPublic__c"      => true,
            "PathNotes__c"     => true,
        ];

        $fileNoteId  = SalesforceDataController::insertSalesforceObj('File_Note__c', $fileNoteData, $application->id);

        $fileNote->sf_file_note             = $fileNoteId;
        $fileNote->sf_lead                  = $objectId;
        $fileNote->sf_opportunity           = SalesforceDataController::fetchConvertedOpportunity($objectId);
        $fileNote->sf_is_published          = true;
        // $fileNote->sf_created_date          = ;
        // $fileNote->sf_last_modified_date    = ;
        $fileNote->sf_created_by            = $event->authUser->id ?? null;
        // $fileNote->sf_creator_name          = ;
        $fileNote->sf_last_modified_by      = $event->authUser->id ?? null;
        // $fileNote->sf_last_modified_by_name = ;

        $fileNote->save();
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {

        $events->listen(
            FlowStatusCompleted::class,
            'App\Listeners\SalesforceEventSubscriber@sendFlowCompletedToSalesforce'
        );

        $events->listen(
            FileNoteCreated::class,
            'App\Listeners\SalesforceEventSubscriber@sendFileNoteToSalesforce'
        );

    }
}
