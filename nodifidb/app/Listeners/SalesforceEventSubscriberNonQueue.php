<?php

namespace App\Listeners;

use App\Events\FileNote\Created as FileNoteCreated;
use App\Http\Controllers\SalesforceDataController;
use Illuminate\Support\Facades\Log;

class SalesforceEventSubscriberNonQueue
{
    public function sendFileNoteToSalesforce($event)
    {
        $LOCAL_ENV = config('app.env') == 'local';

        $fileNote = $event->fileNote;

        $application = $fileNote->application;
        $sub = $application->assisterSubmissions()->active()->first();

        if (is_null($sub) && ! $LOCAL_ENV) {
            abort(404, "Application[$application->id] does not have Sub");
        }

        $objectId = data_get($sub->external_data, 'sf-lead');
        if ($LOCAL_ENV) {
            // $objectId = '00Q2e000001TJwKEAW'; //with Opp
            $objectId = '00Q2O000001SzUMUA0'; //without Opp
        }

        if ((is_null($objectId) && is_null(data_get($sub->external_data, 'sf-scenario'))) && ! $LOCAL_ENV) {
            abort(404, "Application[$application->id] - Sub[$sub->id] doesn't contain sf_lead or sf_scenario");
        }

        // * Get SF Opp ID

        $SalesforceOppId = data_get($sub->external_data, 'sf-opportunity');

        if ($objectId != null && blank($SalesforceOppId)) {
            $SalesforceOppId = SalesforceDataController::fetchConvertedOpportunityId($objectId);

            Log::info('Fetch Opportunity ID. Application ID: '.$application->id.', SF Object ID: '.$SalesforceOppId);
        }

        $fileNoteData = [
            'Lead__c'          => $objectId ?? null,
            'Case__c'          => data_get($sub->external_data, 'sf-scenario'),
            'Opportunity__c'   => $SalesforceOppId ?? null,
            'Body__c'          => $fileNote->sf_comment_body,
            'IsPublic__c'      => true,
            'PathNotes__c'     => true,
        ];

        $fileNoteId = SalesforceDataController::insertSalesforceObj('File_Note__c', $fileNoteData, $application);

        if (! is_array($fileNoteId)) {
            Log::info('Created File Note Record. Application ID: '.$application->id.', SF Object ID: '.$fileNoteId);
        } else {
            Log::debug('Error. No File Note Created. Application ID: '.$application->id, $fileNoteId);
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
