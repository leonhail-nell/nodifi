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
    protected $signature = 'app:nodificrm:sync {groupId?} {applicationId?} {--csv}';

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

        $doCsv = $this->input->getOption('csv');

        $applications = match (true) {
            $this->input->hasArgument('groupId') => Application::where('group_id', $this->input->getArgument('groupId'))->get(),
            $this->input->hasArgument('applicationId') => Application::where('id', $this->input->getArgument('applicationId'))->get(),
            default => collect([])
        };

        $chunks = $applications->chunk(100);

        $bar = $this->output->createProgressBar($chunks->count());

        $troCsv = '';
        $oppCsv = '';

        foreach ($chunks as $index => $chunk) {
            if ($doCsv) {
                $oppCsv .= $this->arrayToCsv(
                    $applications->map(fn ($a) => [
                        'NodifiApplicationExternalID__c' => $a->id,
                        ...OpportunityData::fromApplication($a)->toArray(),
                    ]),
                    addHeader: $index === 0
                );

                $troCsv .= $this->arrayToCsv(
                    $applications->map(fn ($a) => [
                        'Source_Application_ID__c' => $a->id,
                        ...$this->troGenerator->fromApplication($a),
                    ]),
                    addHeader: $index === 0
                );
            } else {
                $this->syncTro($chunk);
                $this->syncOpportunity($chunk);
            }

            $bar->advance();
        }

        if ($doCsv) {
            file_put_contents('tro.csv', $troCsv);
            file_put_contents('opp.csv', $oppCsv);
        }

        $bar->finish();
    }

    public function arrayToCsv(Collection $records, bool $addHeader = true): string
    {
        $stream = fopen('php://temp', 'r+');
        $header = array_keys($records->first());

        if ($stream) {
            if ($addHeader) {
                fputcsv($stream, $header);
            }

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
            $applications->map(fn ($a) => [
                'Source_Application_ID__c' => $a->id,
                ...$this->troGenerator->fromApplication($a),
            ]),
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
            $applications->map(fn ($a) => [
                'NodifiApplicationExternalID__c' => $a->id,
                ...OpportunityData::fromApplication($a)->toArray(),
            ])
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
