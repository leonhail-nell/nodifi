<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Models\Application\Application;
use App\Models\Application\Note;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;
use RuntimeException;

final class SyncNoteToNodifiCrm extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    public function __construct(
        public Application $application,
        public Note $brokerNote,
    ) {}

    public function handle(Client $salesforce): void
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

        $nodifiCrmId = data_get($salesforce->query(sprintf("SELECT Id FROM Opportunity WHERE NodifiApplicationExternalID__c = '%s'", $this->application->id)), 'records.0.Id')
            ?: $this->application->lead?->nodifi_crm_reference;

        throw_if(
            is_null($nodifiCrmId),
            new RuntimeException('NodifiCRM ID is not set on the application or lead.'),
        );

        $noteResponse = $salesforce->sobjects('ContentNote', [
            'method' => 'POST',
            'body' => [
                'Title' => $this->brokerNote->subject ?: 'Broker Note',
                'Content' => base64_encode(
                    $this->brokerNote->content ?: ''
                ),
            ]]);

        $salesforce->sobjects('ContentDocumentLink', [
            'method' => 'POST',
            'body' => [
                'ShareType' => 'V',
                'LinkedEntityId' => $nodifiCrmId,
                'ContentDocumentId' => data_get($noteResponse, 'id'),
            ]]);
    }
}
