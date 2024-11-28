<?php

namespace App\Jobs\Salesforce;

use App\Events\Application\Submitted as AppSubmitted;
use App\Http\Controllers\EmailController;
use App\Http\Helpers\DataHelpers;
use App\Jobs\Concerns\TagsJobs;
use App\Nodifi\SalesforcePush;
use App\Nodifi\Services\MappingService;
use App\NodifiCRM\Jobs\PushApplicationToNodifiCrm;
use App\Traits\EmailData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class FlowCompleted extends SalesforcePush implements ShouldQueue
{
    use Dispatchable, EmailData, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            event(new AppSubmitted($this->application, $this->auth, ['ip' => $this->ip, 'flow' => $this->flow, 'client' => $this->client]));

            if (filled($this->application?->referredTo) && $this->application->referredTo->usesNodifiCRM() && ! $this->application->referredTo->trigger_assister_submission) {
                Log::info('Referred hub is not an assister submission, skipping LEVIN push and instead send to NodifiCRM');
                PushApplicationToNodifiCrm::dispatch($this->application);

                return;
            }

            App::make(MappingService::class, [
                'data' => [$this->application,  (Str::contains($this->flow->slug, 'flow-')) ? ['1-1', '1-3', '1-4'] : ['1-1', '1-2']],
            ])->runProcess();

            [$leadDataJSON, $fileNoteBody, $finalJSONList] = $this->mappingResult($this->application->mappingResults()->get());

            $leadData = ['Lead_Data__c' => $leadDataJSON, 'Lead_Related_Data__c' => $finalJSONList];

            $leadDataJSON = json_decode($leadDataJSON, true);

            $sfLead = $this->salesforce->fetchLead($leadDataJSON);

            if (blank($sfLead)) {
                $sfLeadId = $this->createLeadToSalesforce($leadDataJSON, $leadData);

                $this->createFileNoteToSalesforce($sfLeadId, $fileNoteBody);

                $this->createFrontendSubmission();
            } else {
                $leadData['Id'] = $sfLead;

                $this->updateLeadToSalesforce($leadDataJSON, $leadData);

                $this->updateFileNoteToSalesforce($leadData, $fileNoteBody);

                $this->createFrontendSubmission();
            }
        } catch (Throwable $e) {
            $this->failed(DataHelpers::makePrettyException($e));

            Log::error('Salesforce data push failed', [
                'error' => $e->getMessage(),
                'application' => $this->application->id,
            ]);
        }
    }

    private function createFileNoteToSalesforce($sfLeadId, $fileNoteBody)
    {
        if (! Str::contains($this->flow->slug, 'flow-') && ! blank($sfLeadId)) {
            return;
        }

        $fileNoteData = [
            'Lead__c' => $sfLeadId,
            'Body__c' => "{$fileNoteBody}",
            'IsPublic__c' => true,
            'PathNotes__c' => true,
        ];

        $sf_file_note_id = $this->salesforce->insertSalesforceObj('File_Note__c', $fileNoteData, $this->application);

        if (! blank($sf_file_note_id)) {
            $this->assisterSub->fresh();
            $this->assisterSub->update([
                'external_data' => [
                    'sf-file-note' => $sf_file_note_id,
                ],
            ]);

            Log::info('Created File Note in Salesforce. ', [
                'application_id' => $this->application->id,
                'sf_file_note_id' => $sf_file_note_id,
            ]);
        }
    }

    private function updateFileNoteToSalesforce($leadData, $fileNoteBody)
    {
        if (! Str::contains($this->flow->slug, 'flow-')) {
            return;
        }

        $sfFileNote = $this->salesforce->fetchFileNoteBody(data_get($leadData, 'Id'));

        $fileNoteData = [
            'Id' => $sfFileNote->Id,
            'Lead__c' => data_get($leadData, 'Id'),
            'Body__c' => ''.$fileNoteBody.'<hr><br>'.$sfFileNote->Body__c,
            'IsPublic__c' => true,
            'PathNotes__c' => true,
        ];

        $sf_file_note_id = $this->salesforce->updateSalesforceObj('File_Note__c', $fileNoteData, $this->application);

        if (! blank($sf_file_note_id) && ! is_array($sf_file_note_id)) {
            $this->assisterSub->fresh();
            $this->assisterSub->update([
                'external_data' => data_set($this->assisterSub->external_data, 'sf-file-note', $sf_file_note_id),
            ]);

            Log::info('Updated File Note in Salesforce.', [
                'application_id' => $this->application->id,
                'sf_file_note_id' => $sf_file_note_id,
            ]);
        }

        if (! Str::contains(strtolower(data_get($sf_file_note_id, 'message')), 'data value too large')) {
            return;
        }

        $fileNoteData['Application_Id'] = $this->application->id;

        $emailData = [
            'to' => config('mail.to.platform_errors.address'),
            'subject' => ucfirst(config('app.env')).' - File Note Error',
            'body' => $this->getErrorFileNoteBody((object) $fileNoteData),
            'template' => 'emails/templates/bits/error-file-note',
        ];

        App::make(EmailController::class, [
            'data' => (object) $emailData,
        ])->sendMail();

        Log::info('File note error sent', [
            'subject' => ucfirst(config('app.env')).' - File Note Error',
            'salesforce_support' => config('mail.to.salesforce_support.0.address'),
        ]);
    }

    private function mappingResult($mappingResults)
    {
        foreach ($mappingResults as $result) {
            if ($result->mapping_id == '1-1') {
                $leadDataJSON = $result->output;
            }

            if ($result->mapping_id == '1-4') {
                $fileNoteBody = $result->output;
            }

            if ($result->mapping_id == '1-3' || $result->mapping_id == '1-2') {
                $finalJSONList = $result->output;
            }
        }

        return [
            $leadDataJSON ?? null,
            $fileNoteBody ?? null,
            $finalJSONList ?? null,
        ];
    }
}
