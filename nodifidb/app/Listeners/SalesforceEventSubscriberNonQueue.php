<?php

namespace App\Listeners;

use App\Events\FileNote\Created as FileNoteCreated;
use App\Http\Controllers\SalesforceDataController;

class SalesforceEventSubscriberNonQueue
{
    public function sendFileNoteToSalesforce($event) {

        $fileNote = $event->fileNote;

        $application = $fileNote->application;

        $objectId = $application->sub->sf_object_id;
        // $objectId = '00Q2O000001TChQUAW'; // sample only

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
