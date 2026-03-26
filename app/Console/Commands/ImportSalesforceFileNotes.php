<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Gateways\Salesforce\Requests\QueryMoreRequest;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Models\Application\Note;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use myoutdeskllc\SalesforcePhp\SalesforceApi;

use function Laravel\Prompts\progress;

/**
 * Imports File_Note__c records from Salesforce NodifiCRM into the Nodifi notes table.
 *
 * Defaults to dry-run mode - pass --commit to write records.
 */
final class ImportSalesforceFileNotes extends Command
{
    protected $signature = 'app:import-salesforce-file-notes
                            {groupId  : The broker group ID to import notes for}
                            {--commit : Execute changes (default is dry-run)}';

    protected $description = 'Import file note records from Salesforce into NodifiCRM for a broker group.';

    /** @var array<string, string|null> SF UserId → Nodifi User ID (null = no match found) */
    private array $sfUserMap = [];

    private SalesforceApi $salesforce;

    /** @var array<string, array{imported: int, skipped: int, unmatched: int}> */
    private array $stats = [
        'applications' => ['imported' => 0, 'skipped' => 0, 'unmatched' => 0],
        'leads' => ['imported' => 0, 'skipped' => 0, 'unmatched' => 0],
        'individuals' => ['imported' => 0, 'skipped' => 0, 'unmatched' => 0],
        'organisations' => ['imported' => 0, 'skipped' => 0, 'unmatched' => 0],
    ];

    public function handle(SalesforceApi $salesforce): int
    {
        $this->salesforce = $salesforce;

        $groupId = $this->argument('groupId');
        $commit = (bool) $this->option('commit');

        $group = Group::find($groupId);

        if (! $group) {
            $this->error("Group [{$groupId}] not found.");

            return Command::FAILURE;
        }

        if (! $commit) {
            $this->line('<fg=yellow>Dry run - no changes will be made. Pass --commit to execute.</>');
        }

        // Resolve the fallback user for created_by_id: first active group-app-manager.
        $fallbackUser = $group->groupAppManagers()->first();

        if (! $fallbackUser) {
            $this->error("Group [{$groupId}] has no active group-app-manager user - cannot resolve a fallback created_by_id.");

            return Command::FAILURE;
        }

        $this->sfUserMap = [];

        // Run all five import phases.
        $this->importApplicationNotes($group, $fallbackUser, $commit);
        $this->importLeadNotes($group, $fallbackUser, $commit);
        $this->importIndividualAccountNotes($group, $fallbackUser, $commit);
        $this->importOrganisationAccountNotes($group, $fallbackUser, $commit);
        $this->importIndividualContactNotes($group, $fallbackUser, $commit);

        $this->renderSummary($commit);

        if (! $commit) {
            $this->line('');
            $this->line('<fg=yellow>This was a dry run. Re-run with --commit to write records.</>');
        }

        return Command::SUCCESS;
    }

    private function importApplicationNotes(Group $group, User $fallbackUser, bool $commit): void
    {
        $query = Application::where('group_id', $group->id)->select('id');
        $total = $query->count();

        if ($total === 0) {
            return;
        }

        $bar = progress(label: 'Importing application notes', steps: (int) ceil($total / 400));
        $bar->start();

        $query->chunk(400, function ($applications) use ($fallbackUser, $commit, $bar): void {
            $ids = $applications->pluck('id')->implode("','");
            $soql = "SELECT Id, Subject__c, Note_Body__c, Is_Public__c, CreatedById, CreatedDate,
                            LastModifiedById, Related_Opportunity__r.NodifiApplicationExternalID__c
                     FROM File_Note__c
                     WHERE Related_Opportunity__r.NodifiApplicationExternalID__c IN ('{$ids}')";

            $records = $this->fetchAll($soql);
            $existing = $this->loadExistingExternalIds(array_map(fn ($r) => $r['Id'], $records));

            $this->resolveUserMap($records);

            foreach ($records as $record) {
                $sfId = $record['Id'];
                $noteableId = $record['Related_Opportunity__r']['NodifiApplicationExternalID__c'] ?? null;

                if (! $noteableId) {
                    $this->stats['applications']['unmatched']++;
                    Log::warning('ImportSalesforceFileNotes: no_application_found', ['sf_id' => $sfId]);

                    continue;
                }

                if (isset($existing[$sfId])) {
                    $this->stats['applications']['skipped']++;

                    continue;
                }

                if ($commit) {
                    $this->createNote(
                        sfRecord: $record,
                        noteableId: (string) $noteableId,
                        noteableType: 'applications',
                        fallbackUser: $fallbackUser,
                    );
                }

                $this->stats['applications']['imported']++;
            }

            $bar->advance();
        });

        $bar->finish();
    }

    private function importLeadNotes(Group $group, User $fallbackUser, bool $commit): void
    {
        $query = Lead::whereHas('application', fn ($q) => $q->where('group_id', $group->id))->select('id');
        $total = $query->count();

        if ($total === 0) {
            return;
        }

        $bar = progress(label: 'Importing lead notes', steps: (int) ceil($total / 400));
        $bar->start();

        $query->chunk(400, function ($leads) use ($fallbackUser, $commit, $bar): void {
            $ids = $leads->pluck('id')->implode("','");
            $soql = "SELECT Id, Subject__c, Note_Body__c, Is_Public__c, CreatedById, CreatedDate,
                            LastModifiedById, Related_Lead__r.NodifiLead__c
                     FROM File_Note__c
                     WHERE Related_Lead__r.NodifiLead__c IN ('{$ids}')";

            $records = $this->fetchAll($soql);
            $existing = $this->loadExistingExternalIds(array_map(fn ($r) => $r['Id'], $records));

            $this->resolveUserMap($records);

            foreach ($records as $record) {
                $sfId = $record['Id'];
                $leadId = $record['Related_Lead__r']['NodifiLead__c'] ?? null;

                if (! $leadId) {
                    $this->stats['leads']['unmatched']++;
                    Log::warning('ImportSalesforceFileNotes: no_lead_found', ['sf_id' => $sfId]);

                    continue;
                }

                if (isset($existing[$sfId])) {
                    $this->stats['leads']['skipped']++;

                    continue;
                }

                if ($commit) {
                    $this->createNote(
                        sfRecord: $record,
                        noteableId: (string) $leadId,
                        noteableType: 'leads',
                        fallbackUser: $fallbackUser,
                    );
                }

                $this->stats['leads']['imported']++;
            }

            $bar->advance();
        });

        $bar->finish();
    }

    private function importIndividualAccountNotes(Group $group, User $fallbackUser, bool $commit): void
    {
        // Sub-phase C1: match by external_id (Account.NodifiID__c = individuals.external_id).
        $c1Query = Individual::where('owning_broker_group_id', $group->id)
            ->whereNotNull('external_id')
            ->select(['id', 'external_id']);

        $c1Total = $c1Query->count();

        if ($c1Total > 0) {
            $bar = progress(label: 'Importing individual notes (account / external_id)', steps: (int) ceil($c1Total / 400));
            $bar->start();

            $c1Query->chunk(400, function ($individuals) use ($fallbackUser, $commit, $bar): void {
                $map = $individuals->pluck('id', 'external_id')->all();
                $ids = $individuals->pluck('external_id')->implode("','");
                $soql = "SELECT Id, Subject__c, Note_Body__c, Is_Public__c, CreatedById, CreatedDate,
                                LastModifiedById, Related_Account__c
                         FROM File_Note__c
                         WHERE Related_Account__c IN ('{$ids}')";

                $records = $this->fetchAll($soql);
                $existing = $this->loadExistingExternalIds(array_map(fn ($r) => $r['Id'], $records));

                $this->resolveUserMap($records);

                foreach ($records as $record) {
                    $sfId = $record['Id'];
                    $sfAccountId = $record['Related_Account__c'] ?? null;
                    $individualId = $sfAccountId ? ($map[$sfAccountId] ?? null) : null;

                    if (! $individualId) {
                        // Will be retried in C2 or logged as unmatched at the end.
                        continue;
                    }

                    if (isset($existing[$sfId])) {
                        $this->stats['individuals']['skipped']++;

                        continue;
                    }

                    if ($commit) {
                        $this->createNote(
                            sfRecord: $record,
                            noteableId: $individualId,
                            noteableType: 'individuals',
                            fallbackUser: $fallbackUser,
                        );
                    }

                    $this->stats['individuals']['imported']++;
                }

                $bar->advance();
            });

            $bar->finish();
        }

        // Sub-phase C2: match by mycrm_id fallback (Account.MyCRM_ID__c = individuals.mycrm_id),
        // scoped to those without external_id to avoid duplication.
        $c2Query = Individual::where('owning_broker_group_id', $group->id)
            ->whereNotNull('mycrm_id')
            ->whereNull('external_id')
            ->select(['id', 'mycrm_id']);

        $c2Total = $c2Query->count();

        if ($c2Total > 0) {
            $bar = progress(label: 'Importing individual notes (account / mycrm_id)', steps: (int) ceil($c2Total / 400));
            $bar->start();

            $c2Query->chunk(400, function ($individuals) use ($fallbackUser, $commit, $bar): void {
                $map = $individuals->pluck('id', 'mycrm_id')->all();
                $ids = $individuals->pluck('mycrm_id')->implode("','");
                $soql = "SELECT Id, Subject__c, Note_Body__c, Is_Public__c, CreatedById, CreatedDate,
                                LastModifiedById, Related_Account__r.MyCRM_ID__c
                         FROM File_Note__c
                         WHERE Related_Account__r.RecordType.Name = 'Individual'
                           AND Related_Account__r.MyCRM_ID__c IN ('{$ids}')";

                $records = $this->fetchAll($soql);
                $existing = $this->loadExistingExternalIds(array_map(fn ($r) => $r['Id'], $records));

                $this->resolveUserMap($records);

                foreach ($records as $record) {
                    $sfId = $record['Id'];
                    $myCrmId = $record['Related_Account__r']['MyCRM_ID__c'] ?? null;
                    $individualId = $myCrmId !== null ? ($map[(int) $myCrmId] ?? null) : null;

                    if (! $individualId) {
                        $this->stats['individuals']['unmatched']++;
                        Log::warning('ImportSalesforceFileNotes: no_individual_found', [
                            'sf_id' => $sfId,
                            'reason' => 'no_mycrm_match',
                        ]);

                        continue;
                    }

                    if (isset($existing[$sfId])) {
                        $this->stats['individuals']['skipped']++;

                        continue;
                    }

                    if ($commit) {
                        $this->createNote(
                            sfRecord: $record,
                            noteableId: $individualId,
                            noteableType: 'individuals',
                            fallbackUser: $fallbackUser,
                        );
                    }

                    $this->stats['individuals']['imported']++;
                }

                $bar->advance();
            });

            $bar->finish();
        }
    }

    private function importOrganisationAccountNotes(Group $group, User $fallbackUser, bool $commit): void
    {
        // Sub-phase D1: match by external_id.
        $d1Query = Organisation::where('owning_broker_group_id', $group->id)
            ->whereNotNull('external_id')
            ->select(['id', 'external_id']);

        $d1Total = $d1Query->count();

        if ($d1Total > 0) {
            $bar = progress(label: 'Importing organisation notes (account / external_id)', steps: (int) ceil($d1Total / 400));
            $bar->start();

            $d1Query->chunk(400, function ($organisations) use ($fallbackUser, $commit, $bar): void {
                $map = $organisations->pluck('id', 'external_id')->all();
                $ids = $organisations->pluck('external_id')->implode("','");
                $soql = "SELECT Id, Subject__c, Note_Body__c, Is_Public__c, CreatedById, CreatedDate,
                                LastModifiedById, Related_Account__c
                         FROM File_Note__c
                         WHERE Related_Account__c IN ('{$ids}')";

                $records = $this->fetchAll($soql);
                $existing = $this->loadExistingExternalIds(array_map(fn ($r) => $r['Id'], $records));

                $this->resolveUserMap($records);

                foreach ($records as $record) {
                    $sfId = $record['Id'];
                    $sfAccountId = $record['Related_Account__c'] ?? null;
                    $organisationId = $sfAccountId ? ($map[$sfAccountId] ?? null) : null;

                    if (! $organisationId) {
                        continue;
                    }

                    if (isset($existing[$sfId])) {
                        $this->stats['organisations']['skipped']++;

                        continue;
                    }

                    if ($commit) {
                        $this->createNote(
                            sfRecord: $record,
                            noteableId: $organisationId,
                            noteableType: 'organisations',
                            fallbackUser: $fallbackUser,
                        );
                    }

                    $this->stats['organisations']['imported']++;
                }

                $bar->advance();
            });

            $bar->finish();
        }

        // Sub-phase D2: match by mycrm_id fallback.
        $d2Query = Organisation::where('owning_broker_group_id', $group->id)
            ->whereNotNull('mycrm_id')
            ->whereNull('external_id')
            ->select(['id', 'mycrm_id']);

        $d2Total = $d2Query->count();

        if ($d2Total > 0) {
            $bar = progress(label: 'Importing organisation notes (account / mycrm_id)', steps: (int) ceil($d2Total / 400));
            $bar->start();

            $d2Query->chunk(400, function ($organisations) use ($fallbackUser, $commit, $bar): void {
                $map = $organisations->pluck('id', 'mycrm_id')->all();
                $ids = $organisations->pluck('mycrm_id')->implode("','");
                $soql = "SELECT Id, Subject__c, Note_Body__c, Is_Public__c, CreatedById, CreatedDate,
                                LastModifiedById, Related_Account__r.MyCRM_ID__c
                         FROM File_Note__c
                         WHERE Related_Account__r.RecordType.Name = 'Organisation'
                           AND Related_Account__r.MyCRM_ID__c IN ('{$ids}')";

                $records = $this->fetchAll($soql);
                $existing = $this->loadExistingExternalIds(array_map(fn ($r) => $r['Id'], $records));

                $this->resolveUserMap($records);

                foreach ($records as $record) {
                    $sfId = $record['Id'];
                    $myCrmId = $record['Related_Account__r']['MyCRM_ID__c'] ?? null;
                    $organisationId = $myCrmId !== null ? ($map[(int) $myCrmId] ?? null) : null;

                    if (! $organisationId) {
                        $this->stats['organisations']['unmatched']++;
                        Log::warning('ImportSalesforceFileNotes: no_organisation_found', [
                            'sf_id' => $sfId,
                            'reason' => 'no_mycrm_match',
                        ]);

                        continue;
                    }

                    if (isset($existing[$sfId])) {
                        $this->stats['organisations']['skipped']++;

                        continue;
                    }

                    if ($commit) {
                        $this->createNote(
                            sfRecord: $record,
                            noteableId: $organisationId,
                            noteableType: 'organisations',
                            fallbackUser: $fallbackUser,
                        );
                    }

                    $this->stats['organisations']['imported']++;
                }

                $bar->advance();
            });

            $bar->finish();
        }
    }

    private function importIndividualContactNotes(Group $group, User $fallbackUser, bool $commit): void
    {
        // Sub-phase E1: match by external_id (Contact.NodifiID__c = individuals.external_id).
        $e1Query = Individual::where('owning_broker_group_id', $group->id)
            ->whereNotNull('external_id')
            ->select(['id', 'external_id']);

        $e1Total = $e1Query->count();

        if ($e1Total > 0) {
            $bar = progress(label: 'Importing individual notes (contact / external_id)', steps: (int) ceil($e1Total / 400));
            $bar->start();

            $e1Query->chunk(400, function ($individuals) use ($fallbackUser, $commit, $bar): void {
                $map = $individuals->pluck('id', 'external_id')->all();
                $ids = $individuals->pluck('external_id')->implode("','");
                $soql = "SELECT Id, Subject__c, Note_Body__c, Is_Public__c, CreatedById, CreatedDate,
                                LastModifiedById, Related_Contact__c
                         FROM File_Note__c
                         WHERE Related_Contact__c IN ('{$ids}')";

                $records = $this->fetchAll($soql);
                $existing = $this->loadExistingExternalIds(array_map(fn ($r) => $r['Id'], $records));

                $this->resolveUserMap($records);

                foreach ($records as $record) {
                    $sfId = $record['Id'];
                    $sfContactId = $record['Related_Contact__c'] ?? null;
                    $individualId = $sfContactId ? ($map[$sfContactId] ?? null) : null;

                    if (! $individualId) {
                        continue;
                    }

                    if (isset($existing[$sfId])) {
                        $this->stats['individuals']['skipped']++;

                        continue;
                    }

                    if ($commit) {
                        $this->createNote(
                            sfRecord: $record,
                            noteableId: $individualId,
                            noteableType: 'individuals',
                            fallbackUser: $fallbackUser,
                        );
                    }

                    $this->stats['individuals']['imported']++;
                }

                $bar->advance();
            });

            $bar->finish();
        }

        // Sub-phase E2: match by mycrm_id fallback (Contact.MyCRMID__c = individuals.mycrm_id),
        // scoped to those without external_id to avoid duplication.
        $e2Query = Individual::where('owning_broker_group_id', $group->id)
            ->whereNotNull('mycrm_id')
            ->whereNull('external_id')
            ->select(['id', 'mycrm_id']);

        $e2Total = $e2Query->count();

        if ($e2Total > 0) {
            $bar = progress(label: 'Importing individual notes (contact / mycrm_id)', steps: (int) ceil($e2Total / 400));
            $bar->start();

            $e2Query->chunk(400, function ($individuals) use ($fallbackUser, $commit, $bar): void {
                $map = $individuals->pluck('id', 'mycrm_id')->all();
                $ids = $individuals->pluck('mycrm_id')->implode("','");
                $soql = "SELECT Id, Subject__c, Note_Body__c, Is_Public__c, CreatedById, CreatedDate,
                                LastModifiedById, Related_Contact__r.MyCRMID__c
                         FROM File_Note__c
                         WHERE Related_Contact__r.MyCRMID__c IN ('{$ids}')";

                $records = $this->fetchAll($soql);
                $existing = $this->loadExistingExternalIds(array_map(fn ($r) => $r['Id'], $records));

                $this->resolveUserMap($records);

                foreach ($records as $record) {
                    $sfId = $record['Id'];
                    $myCrmId = $record['Related_Contact__r']['MyCRMID__c'] ?? null;
                    $individualId = $myCrmId !== null ? ($map[(int) $myCrmId] ?? null) : null;

                    if (! $individualId) {
                        $this->stats['individuals']['unmatched']++;
                        Log::warning('ImportSalesforceFileNotes: no_individual_found', [
                            'sf_id' => $sfId,
                            'reason' => 'no_mycrm_match',
                        ]);

                        continue;
                    }

                    if (isset($existing[$sfId])) {
                        $this->stats['individuals']['skipped']++;

                        continue;
                    }

                    if ($commit) {
                        $this->createNote(
                            sfRecord: $record,
                            noteableId: $individualId,
                            noteableType: 'individuals',
                            fallbackUser: $fallbackUser,
                        );
                    }

                    $this->stats['individuals']['imported']++;
                }

                $bar->advance();
            });

            $bar->finish();
        }
    }

    /**
     * Execute a SOQL query and follow nextRecordsUrl pagination until done.
     *
     * @return array<int, array<string, mixed>>
     */
    private function fetchAll(string $soql): array
    {
        $result = $this->salesforce->executeQueryRaw($soql);
        $records = $result['records'] ?? [];

        while (! ($result['done'] ?? true)) {
            $request = new QueryMoreRequest($result['nextRecordsUrl']);
            $response = $this->salesforce->getConnector()->send($request);

            if ($response->failed()) {
                $response->throw();
            }

            $result = $response->json();
            $records = array_merge($records, $result['records'] ?? []);
        }

        return $records;
    }

    /**
     * Pre-load a set of external IDs that already exist in notes, keyed by external_id.
     *
     * @param  array<int, string>  $sfIds
     * @return array<string, true>
     */
    private function loadExistingExternalIds(array $sfIds): array
    {
        if (empty($sfIds)) {
            return [];
        }

        $ids = Note::whereIn('external_id', $sfIds)
            ->pluck('external_id')
            ->all();

        return array_fill_keys($ids, true);
    }

    /**
     * Lazily resolve SF User IDs to Nodifi User IDs, merging new entries into the map.
     *
     * @param  array<int, array<string, mixed>>  $records
     */
    private function resolveUserMap(array $records): void
    {
        $sfUserIds = collect($records)
            ->flatMap(fn ($r) => array_filter([
                $r['CreatedById'] ?? null,
                $r['LastModifiedById'] ?? null,
            ]))
            ->unique()
            ->values()
            ->all();

        $newIds = array_filter($sfUserIds, fn ($id) => ! isset($this->sfUserMap[$id]));

        if (empty($newIds)) {
            return;
        }

        $ids = implode("','", $newIds);
        $sfUsers = $this->salesforce->executeQueryRaw(
            "SELECT Id, NodifiUserId__c FROM User WHERE Id IN ('{$ids}')"
        )['records'] ?? [];

        // Collect all NodifiUserId__c values to look up in our users table.
        $nodifiUserIds = array_filter(array_column($sfUsers, 'NodifiUserId__c'));

        $nodifiUsers = User::whereIn('nodificrm_id', $nodifiUserIds)
            ->pluck('id', 'nodificrm_id')
            ->all();

        foreach ($sfUsers as $sfUser) {
            $sfId = $sfUser['Id'];
            $nodifiCrmId = $sfUser['NodifiUserId__c'] ?? null;
            $nodifiUserId = $nodifiCrmId ? ($nodifiUsers[$nodifiCrmId] ?? null) : null;

            // Store resolved ID or null (meaning no match) to avoid re-fetching.
            $this->sfUserMap[$sfId] = $nodifiUserId;
        }

        // Mark any new SF IDs that weren't returned by SF (i.e. not found) as null.
        foreach ($newIds as $sfId) {
            if (! array_key_exists($sfId, $this->sfUserMap)) {
                $this->sfUserMap[$sfId] = null;
            }
        }
    }

    /**
     * Create a Note record from a Salesforce File_Note__c record, suppressing observers.
     *
     * @param  array<string, mixed>  $sfRecord
     */
    private function createNote(
        array $sfRecord,
        string $noteableId,
        string $noteableType,
        User $fallbackUser,
    ): void {
        $sfCreatedById = $sfRecord['CreatedById'] ?? null;
        $sfUpdatedById = $sfRecord['LastModifiedById'] ?? null;

        $createdById = $sfCreatedById ? ($this->sfUserMap[$sfCreatedById] ?? null) : null;
        $createdById = $createdById ?? $fallbackUser->id;

        $updatedById = $sfUpdatedById ? ($this->sfUserMap[$sfUpdatedById] ?? null) : null;

        $createdAt = isset($sfRecord['CreatedDate'])
            ? Date::parse($sfRecord['CreatedDate'])
            : now();

        Note::withoutEvents(function () use ($sfRecord, $noteableId, $noteableType, $createdById, $updatedById, $createdAt): void {
            // Disable automatic timestamps so that created_at is preserved from the
            // original Salesforce CreatedDate rather than being overwritten by Eloquent.
            Note::withoutTimestamps(fn () => Note::make()->forceFill([
                'external_id' => $sfRecord['Id'],
                'noteable_id' => $noteableId,
                'noteable_type' => $noteableType,
                'created_by_id' => $createdById,
                'updated_by_id' => $updatedById,
                'subject' => $sfRecord['Subject__c'] ?? null,
                'content' => $sfRecord['Note_Body__c'] ?? null,
                'public' => (bool) ($sfRecord['Is_Public__c'] ?? false),
                'is_scratchpad' => false,
                'created_at' => $createdAt,
                'updated_at' => now(),
            ]))->save();
        });
    }

    /**
     * Print the import summary table.
     */
    private function renderSummary(bool $commit): void
    {
        $importedLabel = $commit ? 'Imported' : 'Would Import';

        $this->line('');
        $this->line('<fg=blue>Import Summary</>');

        $rows = [];
        $totalImported = 0;
        $totalSkipped = 0;
        $totalUnmatched = 0;

        foreach ($this->stats as $type => $counts) {
            $rows[] = [
                $type,
                number_format($counts['imported']),
                number_format($counts['skipped']),
                number_format($counts['unmatched']),
            ];
            $totalImported += $counts['imported'];
            $totalSkipped += $counts['skipped'];
            $totalUnmatched += $counts['unmatched'];
        }

        $rows[] = [
            'TOTAL',
            number_format($totalImported),
            number_format($totalSkipped),
            number_format($totalUnmatched),
        ];

        $this->table(
            ['Entity Type', $importedLabel, 'Already Exists', 'Unmatched'],
            $rows,
        );
    }
}
