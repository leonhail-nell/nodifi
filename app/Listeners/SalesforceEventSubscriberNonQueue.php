<?php

namespace App\Listeners;

use App\Events\FileNote\Created as FileNoteCreated;
use App\Http\Controllers\SalesforceDataController;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

class SalesforceEventSubscriberNonQueue
{
    public function sendFileNoteToSalesforce($event)
    {
        $salesforce = App::make(SalesforceDataController::class);
        $fileNote = $event->fileNote;
        $application = $event->application;
        $sub = $event->assisterSub;

        if (blank($sub) && ! app()->isLocal()) {
            abort(404, "Application[{$application->id}] does not have Sub");
        }

        $objectId = data_get($sub->external_data, 'sf-lead');
        $SalesforceOppId = data_get($sub->external_data, 'sf-opportunity');

        if (is_null($objectId)
            && is_null($SalesforceOppId)
            && ! app()->isLocal()
        ) {
            abort(404, "Application[{$application->id}] - Sub[{$sub->id}] doesn't contain sf_lead or sf_scenario or sf_opportunity");
        }

        // * Get SF Opp ID
        if ($objectId != null && blank($SalesforceOppId)) {
            $SalesforceOppId = $salesforce->fetchConvertedOpportunityId($objectId);

            Log::info('Fetch Opportunity ID. Application ID: '.$application->id.', SF Object ID: '.$SalesforceOppId);
        }

        $fileNoteData = [
            'Lead__c' => $objectId ?? null,
            'Case__c' => data_get($sub->external_data, 'sf-case'),
            'Opportunity__c' => $SalesforceOppId ?? null,
            'Body__c' => $fileNote->sf_comment_body,
            'IsPublic__c' => true,
            'PathNotes__c' => true,
        ];

        $fileNoteId = $salesforce->insertSalesforceObj('File_Note__c', $fileNoteData, $application);

        if (! is_array($fileNoteId)) {
            Log::info('Created File Note Record. Application ID: '.$application->id.', SF Object ID: '.$fileNoteId);
        } else {
            Log::error('No File Note Created. Application ID: '.$application->id, [$fileNoteId]);
        }

        $fileNote->sf_file_note = $fileNoteId ?? null;
        $fileNote->sf_lead = $objectId;
        $fileNote->sf_opportunity = $SalesforceOppId;
        $fileNote->sf_is_published = true;
        $fileNote->sf_created_by = $event->authUser->id ?? null;
        $fileNote->sf_last_modified_by = $event->authUser->id ?? null;

        // - populated when it's sf who calls the api
        // $fileNote->sf_created_date          = ;
        // $fileNote->sf_last_modified_date    = ;
        // $fileNote->sf_creator_name          = ;
        // $fileNote->sf_last_modified_by_name = ;

        $fileNote->save();
    }

    /**
     * Register the listeners for the subscriber.
     */
    public function subscribe(Dispatcher $events)
    {
        $events->listen(
            FileNoteCreated::class,
            'App\Listeners\SalesforceEventSubscriberNonQueue@sendFileNoteToSalesforce'
        );
    }
}
