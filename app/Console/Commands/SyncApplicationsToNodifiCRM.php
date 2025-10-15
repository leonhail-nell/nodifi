<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Application\Application;
use App\NodifiCRM\Data\OpportunityData;
use App\NodifiCRM\Data\TROGenerator;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use myoutdeskllc\SalesforcePhp\SalesforceApi;

class SyncApplicationsToNodifiCRM extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:nodificrm:sync {groupId?} {applicationId?} {--csv} {--chunk=100}';

    private SalesforceApi $salesforce;

    private TROGenerator $troGenerator;

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->salesforce = app('salesforce.nodificrm');
        $this->troGenerator = new TROGenerator($this->salesforce);

        $doCsv = $this->input->getOption('csv');
        $chunkSize = $this->input->getOption('chunk') ?: 100;

        $applications = match (true) {
            $this->input->hasArgument('groupId') => Application::where('group_id', $this->input->getArgument('groupId'))->get(),
            $this->input->hasArgument('applicationId') => Application::where('id', $this->input->getArgument('applicationId'))->get(),
            default => collect([])
        };

        $chunks = $applications->chunk($chunkSize);

        $bar = $this->output->createProgressBar($chunks->count());

        $troCsv = '';
        $oppCsv = '';

        foreach ($chunks as $index => $chunk) {
            if ($doCsv) {
                $oppCsv .= $this->arrayToCsv(
                    $chunk
                        ->reject(fn ($a) => is_null($a->loan))
                        ->map(fn ($a) => [
                            'NodifiApplicationExternalID__c' => $a->id,
                            ...OpportunityData::fromApplication($a)->toArray(),
                        ]),
                    addHeader: $index === 0
                );

                $troCsv .= $this->arrayToCsv(
                    $chunk
                        ->reject(fn ($a) => is_null($a->loan))
                        ->map(fn ($a) => [
                            'Source_Application_ID__c' => $a->id,
                            ...$this->troGenerator->fromApplication($a),
                        ]),
                    addHeader: $index === 0
                );
            } else {
                $this->syncTro($chunk);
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
            $applications
                ->reject(fn ($a) => is_null($a->loan))
                ->map(fn ($a) => [
                    'Source_Application_ID__c' => $a->id,
                    ...$this->troGenerator->fromApplication($a),
                ]),
        );

        $bulkApi = $this->salesforce->getBulkApi();

        $bulkJob = $bulkApi->createJobDirectly(
            'TRO_Nodifi_Loan_and_Application__c',
            ',',
            "\n",
            'upsert'
        );

        $bulkApi->uploadJobDataDirectly($bulkJob['id'], $csv);

        $bulkApi->closeJobDirectly($bulkJob['id']);
    }
}
