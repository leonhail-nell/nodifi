<?php

namespace App\Listeners;

use App\Events\FileNote\Created as FileNoteCreated;
use App\Http\Controllers\SalesforceDataController;

class SalesforceEventSubscriberNonQueue
{
    public function sendFileNoteToSalesforce($event) {

        $LOCAL_ENV = config('app.env') == 'local';

        $fileNote = $event->fileNote;

        $application = $fileNote->application;
        $sub = $application->sub;

        if ( is_null($sub) && !$LOCAL_ENV ) {
            abort(404, "Application[$application->id] does not have Sub");
        }

        if ($LOCAL_ENV) {
            $objectId = '00Q2O000001TChQUAW';
            $type = "Lead__c";
        } else {
            if (isset($sub->sf_scenario_id)) {
                $objectId = $sub->sf_scenario_id;
                $type = "Case__c";
            } else if (isset($sub->sf_lead_id)) {
                $objectId = $sub->sf_lead_id;
                $type = "Lead__c";
            } else {
                $objectId = null;
            }
        }

        //$objectId = $LOCAL_ENV ? '00Q2O000001TChQUAW' /* sample only */ : ($sub->sf_scenario_id ?? $sub->sf_lead_id);

        if ( is_null($objectId) && !$LOCAL_ENV ) {
            abort(404, "Application[$application->id] - Sub[$sub->id] doesn't contain sf_lead_id or sf_scenario_id");
        }

        $fileNoteData = [
            $type              => $objectId,
            "Body__c"          => $fileNote->sf_comment_body,
            "IsPublic__c"      => true,
            "PathNotes__c"     => true,
        ];

        $fileNoteId  = SalesforceDataController::insertSalesforceObj('File_Note__c', $fileNoteData, $application->id);

        $fileNote->sf_file_note             = $fileNoteId;
        $fileNote->sf_lead                  = $objectId;
        $fileNote->sf_opportunity           = SalesforceDataController::fetchConvertedOpportunityId($objectId);
        $fileNote->sf_is_published          = true;
        $fileNote->sf_created_by            = $event->authUser->id ?? null;
        $fileNote->sf_last_modified_by      = $event->authUser->id ?? null;

        // - populated when it's sf who calls the api
        // $fileNote->sf_created_date          = ;
        // $fileNote->sf_last_modified_date    = ;
        // $fileNote->sf_creator_name          = ;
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
            FileNoteCreated::class,
            'App\Listeners\SalesforceEventSubscriberNonQueue@sendFileNoteToSalesforce'
        );

    }
}
