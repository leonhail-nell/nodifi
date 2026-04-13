<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Models\Application\Application;
use App\Models\Application\Note;
use App\Salesforce\SalesforceApi;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\Attributes\Queue;
use Illuminate\Support\Facades\Log;
use RuntimeException;

#[Queue('nodificrm')]
final class SyncNoteToNodifiCrm extends NodifiCrmJob implements ShouldQueue
{
    public function __construct(
        public Application $application,
        public Note $brokerNote,
    ) {}

    public function handle(SalesforceApi $salesforce): void
    {
        if (! $this->application->group?->usesNodifiCrm()) {
            return;
        }

        if (! $this->brokerNote->public) {
            Log::info('Broker note is not public, skipping NodifiCRM sync', [
                'note_id' => $this->brokerNote->id,
                'application_id' => $this->application->id,
            ]);

            return;
        }

        $opportunityId = data_get($salesforce->executeQueryRaw(sprintf("SELECT Id FROM Opportunity WHERE NodifiApplicationExternalID__c = '%s'", $this->application->id)), 'records.0.Id');
        $leadId = $this->application->lead?->nodifi_crm_reference;

        throw_if(
            is_null($opportunityId) && is_null($leadId),
            new RuntimeException('NodifiCRM ID is not set on the application or lead.'),
        );

        $salesforce->createRecord('File_Note__c', array_filter([
            'Subject__c' => $this->brokerNote->subject ?: 'Broker Note',
            'Note_Body__c' => $this->brokerNote->content ?: 'No text provided',
            'Related_Lead__c' => $opportunityId ? null : $leadId,
            'Related_Opportunity__c' => $opportunityId,
            'Is_Public__c' => $this->brokerNote->public,
        ]));
    }
}
