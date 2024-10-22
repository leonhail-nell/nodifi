<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Application\Application;
use App\NodifiCRM\Data\OpportunityData;
use App\NodifiCRM\Data\TROGenerator;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Omniphx\Forrest\Client;

class SyncApplicationsToNodifiCRM extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:nodificrm:sync {groupId?} {applicationId?}';

    private Client $salesforce;

    private TROGenerator $troGenerator;

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->salesforce = app('forrest.nodificrm');
        $this->troGenerator = new TROGenerator($this->salesforce);

        $applications = match (true) {
            $this->input->hasArgument('groupId') => Application::where('group_id', $this->input->getArgument('groupId'))->get(),
            $this->input->hasArgument('applicationId') => Application::where('id', $this->input->getArgument('applicationId'))->get(),
            default => collect([])
        };

        $chunks = $applications->chunk(100);

        $bar = $this->output->createProgressBar($chunks->count());

        foreach ($chunks as $chunk) {
            $this->syncTro($chunk);
            $this->syncOpportunity($chunk);

            $bar->advance();
        }

        $bar->finish();
    }

    public function arrayToCsv(Collection $records): string
    {
        $stream = fopen('php://temp', 'r+');

        if ($stream) {
            $records->each(fn ($r) => fputcsv($stream, $r));
            rewind($stream);
            $csv = stream_get_contents($stream);
            fclose($stream);

            return $csv ?: '';
        }

        return '';
    }

    /**
     * @param  Collection<Application>  $applications
     */
    private function syncTro(Collection $applications): void
    {
        $csv = $this->arrayToCsv(
            $applications->map(fn ($a) => $this->troGenerator->fromApplication($a))
        );

        $bulkJob = $this->salesforce->jobs('ingest', [
            'method' => 'POST',
            'body' => [
                'object' => 'TRO_Nodifi_Loan_and_Application__c',
                'externalIdFieldName' => 'Source_Application_ID__c',
                'contentType' => 'CSV',
                'operation' => 'upsert',
            ],
        ]);

        $this->salesforce->jobs("ingest/{$bulkJob['id']}/batches", [
            'method' => 'PUT',
            'headers' => [
                'Content-Type' => 'text/csv',
            ],
            'body' => $csv,
        ]);

        $this->salesforce->jobs("ingest/{$bulkJob['id']}/", [
            'method' => 'PATCH',
            'body' => [
                'state' => 'UploadComplete',
            ],
        ]);
    }

    /**
     * @param  Collection<Application>  $applications
     */
    private function syncOpportunity(Collection $applications): void
    {
        $csv = $this->arrayToCsv(
            $applications->map(fn ($a) => OpportunityData::fromApplication($a)->toArray())
        );

        $bulkJob = $this->salesforce->jobs('ingest', [
            'method' => 'POST',
            'body' => [
                'object' => 'Opportunity',
                'externalIdFieldName' => 'NodifiApplicationExternalID__c',
                'contentType' => 'CSV',
                'operation' => 'update',
            ],
        ]);

        $this->salesforce->jobs("ingest/{$bulkJob['id']}/batches", [
            'method' => 'PUT',
            'headers' => [
                'Content-Type' => 'text/csv',
            ],
            'body' => $csv,
        ]);

        $this->salesforce->jobs("ingest/{$bulkJob['id']}/", [
            'method' => 'PATCH',
            'body' => [
                'state' => 'UploadComplete',
            ],
        ]);
    }
}
