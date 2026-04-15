<?php

declare(strict_types=1);

use App\Console\Commands\ImportSalesforceFileNotes;
use App\Gateways\Salesforce\Requests\QueryMoreRequest;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Models\Application\Note;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Models\Webhooks\WebhookSubscription;
use App\User;
use App\Webhooks\Enums\WebhookEvent;
use Illuminate\Support\Facades\Queue;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

use function Pest\Laravel\artisan;

uses(TenantedTestCase::class);

// ─── Fixtures & Helpers ───────────────────────────────────────────────────────

/**
 * Build a standard Salesforce query response (done: true, no pagination).
 *
 * @param  array<int, array<string, mixed>>  $records
 * @return array<string, mixed>
 */
function sfQueryResponse(array $records): array
{
    return [
        'totalSize' => count($records),
        'done' => true,
        'records' => $records,
    ];
}

/**
 * Mock auth response — returned for any Salesforce login call.
 */
function sfAuth(): MockResponse
{
    return MockResponse::make([
        'access_token' => 'REDACTED',
        'instance_url' => 'https://nodifi.test',
        'token_type' => 'Bearer',
        'issued_at' => '1742965333732',
    ], 200);
}

/**
 * Mock response for an empty SOQL result — no records.
 */
function sfEmpty(): MockResponse
{
    return MockResponse::make(sfQueryResponse([]), 200);
}

/**
 * Build a fake Salesforce User query response for user resolution.
 *
 * @param  array<int, array{sfId: string, nodifiUserId: string|null}>  $users
 * @return array<string, mixed>
 */
function sfUserQueryResponse(array $users): array
{
    return sfQueryResponse(
        array_map(fn ($u) => [
            'attributes' => ['type' => 'User'],
            'Id' => $u['sfId'],
            'NodifiUserId__c' => $u['nodifiUserId'],
        ], $users)
    );
}

/**
 * Build a File_Note__c record for an Opportunity/Application.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function sfApplicationFileNote(string $sfId, string $applicationId, string $createdById = 'SF_USER_001', array $overrides = []): array
{
    return array_merge([
        'attributes' => ['type' => 'File_Note__c'],
        'Id' => $sfId,
        'Subject__c' => 'Test Subject',
        'Note_Body__c' => 'Test note body',
        'Is_Public__c' => false,
        'CreatedById' => $createdById,
        'CreatedDate' => '2025-06-13T06:32:48.000+0000',
        'LastModifiedById' => $createdById,
        'Related_Opportunity__r' => [
            'NodifiApplicationExternalID__c' => $applicationId,
        ],
    ], $overrides);
}

/**
 * Build a File_Note__c record for a Lead.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function sfLeadFileNote(string $sfId, string $leadId, string $createdById = 'SF_USER_001', array $overrides = []): array
{
    return array_merge([
        'attributes' => ['type' => 'File_Note__c'],
        'Id' => $sfId,
        'Subject__c' => 'Lead Note',
        'Note_Body__c' => 'Lead note body',
        'Is_Public__c' => true,
        'CreatedById' => $createdById,
        'CreatedDate' => '2025-06-14T08:00:00.000+0000',
        'LastModifiedById' => $createdById,
        'Related_Lead__r' => [
            'NodifiLead__c' => $leadId,
        ],
    ], $overrides);
}

/**
 * Build a File_Note__c record linked to an Account via Related_Account__c.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function sfAccountFileNote(string $sfId, string $sfAccountId, string $createdById = 'SF_USER_001', array $overrides = []): array
{
    return array_merge([
        'attributes' => ['type' => 'File_Note__c'],
        'Id' => $sfId,
        'Subject__c' => 'Account Note',
        'Note_Body__c' => 'Account note body',
        'Is_Public__c' => false,
        'CreatedById' => $createdById,
        'CreatedDate' => '2025-07-01T10:00:00.000+0000',
        'LastModifiedById' => $createdById,
        'Related_Account__c' => $sfAccountId,
    ], $overrides);
}

/**
 * Build a File_Note__c record for an Account with MyCRM_ID__c (fallback lookup).
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function sfAccountMyCrmFileNote(string $sfId, int $myCrmId, string $createdById = 'SF_USER_001', array $overrides = []): array
{
    return array_merge([
        'attributes' => ['type' => 'File_Note__c'],
        'Id' => $sfId,
        'Subject__c' => 'MyCRM Account Note',
        'Note_Body__c' => 'MyCRM account note body',
        'Is_Public__c' => false,
        'CreatedById' => $createdById,
        'CreatedDate' => '2025-07-02T12:00:00.000+0000',
        'LastModifiedById' => $createdById,
        'Related_Account__r' => [
            'MyCRM_ID__c' => $myCrmId,
        ],
    ], $overrides);
}

/**
 * Build a File_Note__c record for a Contact linked via Related_Contact__c.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function sfContactFileNote(string $sfId, string $sfContactId, string $createdById = 'SF_USER_001', array $overrides = []): array
{
    return array_merge([
        'attributes' => ['type' => 'File_Note__c'],
        'Id' => $sfId,
        'Subject__c' => 'Contact Note',
        'Note_Body__c' => 'Contact note body',
        'Is_Public__c' => false,
        'CreatedById' => $createdById,
        'CreatedDate' => '2025-07-03T09:00:00.000+0000',
        'LastModifiedById' => $createdById,
        'Related_Contact__c' => $sfContactId,
    ], $overrides);
}

/**
 * Build a File_Note__c record for a Contact with MyCRMID__c (fallback).
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function sfContactMyCrmFileNote(string $sfId, int $myCrmId, string $createdById = 'SF_USER_001', array $overrides = []): array
{
    return array_merge([
        'attributes' => ['type' => 'File_Note__c'],
        'Id' => $sfId,
        'Subject__c' => 'Contact MyCRM Note',
        'Note_Body__c' => 'Contact mycrm note body',
        'Is_Public__c' => false,
        'CreatedById' => $createdById,
        'CreatedDate' => '2025-07-04T11:00:00.000+0000',
        'LastModifiedById' => $createdById,
        'Related_Contact__r' => [
            'MyCRMID__c' => $myCrmId,
        ],
    ], $overrides);
}

/**
 * Create a group with an active group-app-manager user attached to it.
 * Returns [$group, $manager].
 *
 * @return array{0: Group, 1: User}
 */
function makeGroupWithManager(): array
{
    $group = Group::factory()->nodifiCrm()->canOwnApplications()->create();
    $manager = User::factory()->active()->groupAppManager()->create([
        'default_group_id' => $group->id,
    ]);
    $group->users()->attach($manager);

    return [$group, $manager];
}

/**
 * Build the standard Saloon mock sequence for a run where NO notes are imported.
 *
 * Sequence: auth, then enough empty responses to cover all phases with no entities.
 *
 * @return list<MockResponse>
 */
function sfNoOpSequence(): array
{
    return [sfAuth(), sfEmpty()];
}

/**
 * Build the Saloon mock sequence for an application-notes-only run.
 *
 * Sequence: auth, Phase A response, user resolution, then empty for phases B–E.
 *
 * @param  array<string, mixed>  $phaseARecords  Already-wrapped sfQueryResponse records.
 * @param  array<string, mixed>  $userQueryResponse
 * @return list<MockResponse>
 */
function sfApplicationOnlySequence(array $phaseARecords, array $userQueryResponse): array
{
    return [
        sfAuth(),
        MockResponse::make(sfQueryResponse($phaseARecords), 200),
        MockResponse::make($userQueryResponse, 200),
        sfEmpty(), // Phase B
        sfEmpty(), // Phase C1
        sfEmpty(), // Phase C2
        sfEmpty(), // Phase D1
        sfEmpty(), // Phase D2
        sfEmpty(), // Phase E1
        sfEmpty(), // Phase E2
    ];
}

// ─── Command scaffolding ──────────────────────────────────────────────────────

describe(ImportSalesforceFileNotes::class, function () {
    describe('command scaffolding', function () {
        it('fails when the group does not exist', function () {
            Saloon::fake(sfNoOpSequence());

            artisan('app:import-salesforce-file-notes', ['groupId' => 'nonexistent-group-id'])
                ->assertExitCode(1);
        });

        it('fails when the group has no active group-app-manager', function () {
            $group = Group::factory()->nodifiCrm()->canOwnApplications()->create();
            // No users attached at all — groupAppManagers() returns empty.

            Saloon::fake(sfNoOpSequence());

            artisan('app:import-salesforce-file-notes', ['groupId' => $group->id])
                ->assertExitCode(1);
        });

        it('outputs a dry-run notice without --commit', function () {
            [$group] = makeGroupWithManager();

            Saloon::fake(sfNoOpSequence());

            artisan('app:import-salesforce-file-notes', ['groupId' => $group->id])
                ->expectsOutputToContain('Dry run')
                ->assertExitCode(0);
        });

        it('does not output a dry-run notice with --commit', function () {
            [$group] = makeGroupWithManager();

            Saloon::fake(sfNoOpSequence());

            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])
                ->doesntExpectOutputToContain('Dry run')
                ->assertExitCode(0);
        });

        it('outputs a reminder to re-run with --commit after a dry run', function () {
            [$group] = makeGroupWithManager();

            Saloon::fake(sfNoOpSequence());

            artisan('app:import-salesforce-file-notes', ['groupId' => $group->id])
                ->expectsOutputToContain('--commit')
                ->assertExitCode(0);
        });

        it('prints a summary table', function () {
            [$group] = makeGroupWithManager();

            Saloon::fake(sfNoOpSequence());

            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])
                ->expectsOutputToContain('Import Summary')
                ->expectsOutputToContain('applications')
                ->expectsOutputToContain('leads')
                ->expectsOutputToContain('individuals')
                ->expectsOutputToContain('organisations')
                ->assertExitCode(0);
        });
    });

    // ─── Dry-run mode ─────────────────────────────────────────────────────────

    describe('dry-run mode', function () {
        it('does not write notes in dry-run mode even when SF returns records', function () {
            [$group, $manager] = makeGroupWithManager();
            $application = Application::factory()->for($group, 'group')->create();

            Saloon::fake([
                sfAuth(),
                // Phase A: one file note returned.
                MockResponse::make(sfQueryResponse([
                    sfApplicationFileNote('SF_NOTE_001', $application->id, 'SF_USER_001'),
                ]), 200),
                // User resolution
                MockResponse::make(sfQueryResponse([]), 200),
                sfEmpty(), // Phase B
                sfEmpty(), // Phase C1
                sfEmpty(), // Phase C2
                sfEmpty(), // Phase D1
                sfEmpty(), // Phase D2
                sfEmpty(), // Phase E1
                sfEmpty(), // Phase E2
            ]);

            $noteCountBefore = Note::count();

            artisan('app:import-salesforce-file-notes', ['groupId' => $group->id])
                ->assertExitCode(0);

            expect(Note::count())->toBe($noteCountBefore);
        });
    });

    // ─── Phase A: Application notes ───────────────────────────────────────────

    describe('Phase A — application notes', function () {
        it('imports application notes on commit', function () {
            [$group, $manager] = makeGroupWithManager();
            $application = Application::factory()->for($group, 'group')->create();

            $nodifiCrmId = 'NODIFI_USER_'.$manager->id;
            $manager->update(['nodificrm_id' => $nodifiCrmId]);

            Saloon::fake(sfApplicationOnlySequence(
                phaseARecords: [sfApplicationFileNote('SF_NOTE_APP_001', $application->id, 'SF_USER_001')],
                userQueryResponse: sfUserQueryResponse([['sfId' => 'SF_USER_001', 'nodifiUserId' => $nodifiCrmId]]),
            ));

            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            $note = Note::where('external_id', 'SF_NOTE_APP_001')->first();

            expect($note)
                ->not->toBeNull()
                ->noteable_type->toBe('applications')
                ->noteable_id->toEqual($application->id)
                ->subject->toBe('Test Subject')
                ->external_id->toBe('SF_NOTE_APP_001')
                ->created_by_id->toEqual($manager->id);
        });

        it('uses the fallback group-app-manager when the SF creator has no matching Nodifi user', function () {
            [$group, $manager] = makeGroupWithManager();
            $application = Application::factory()->for($group, 'group')->create();

            Saloon::fake(sfApplicationOnlySequence(
                phaseARecords: [sfApplicationFileNote('SF_NOTE_FALLBACK_001', $application->id, 'SF_UNKNOWN_USER')],
                userQueryResponse: sfUserQueryResponse([['sfId' => 'SF_UNKNOWN_USER', 'nodifiUserId' => null]]),
            ));

            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            $note = Note::where('external_id', 'SF_NOTE_FALLBACK_001')->first();

            expect($note)
                ->not->toBeNull()
                ->created_by_id->toEqual($manager->id);
        });

        it('preserves the original Salesforce CreatedDate', function () {
            [$group] = makeGroupWithManager();
            $application = Application::factory()->for($group, 'group')->create();

            Saloon::fake(sfApplicationOnlySequence(
                phaseARecords: [
                    sfApplicationFileNote('SF_NOTE_DATE_001', $application->id, 'SF_USER_001', [
                        'CreatedDate' => '2024-03-15T14:30:00.000+0000',
                    ]),
                ],
                userQueryResponse: sfQueryResponse([]), // SF user not found; fallback used
            ));

            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            $note = Note::where('external_id', 'SF_NOTE_DATE_001')->first();

            expect($note)
                ->not->toBeNull()
                ->created_at->format('Y-m-d')->toBe('2024-03-15');
        });

        it('does not import notes for applications belonging to other groups', function () {
            [$group] = makeGroupWithManager();
            [$otherGroup] = makeGroupWithManager();

            $otherApplication = Application::factory()->for($otherGroup, 'group')->create();

            Saloon::fake(sfNoOpSequence());

            // Run the import for $group — $otherApplication belongs to $otherGroup.
            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            expect(Note::where('noteable_id', $otherApplication->id)->count())->toBe(0);
        });
    });

    // ─── Phase B: Lead notes ──────────────────────────────────────────────────

    describe('Phase B — lead notes', function () {
        it('imports lead notes on commit', function () {
            [$group, $manager] = makeGroupWithManager();
            $application = Application::factory()->for($group, 'group')->create();
            $lead = Lead::factory()->for($application)->create();

            $nodifiCrmId = 'NODIFI_LEAD_'.$manager->id;
            $manager->update(['nodificrm_id' => $nodifiCrmId]);

            Saloon::fake([
                sfAuth(),
                sfEmpty(), // Phase A — no applications have SF notes (group has app but no matching notes)
                // Phase B: lead note
                MockResponse::make(sfQueryResponse([
                    sfLeadFileNote('SF_NOTE_LEAD_001', $lead->id, 'SF_USER_001'),
                ]), 200),
                MockResponse::make(sfUserQueryResponse([
                    ['sfId' => 'SF_USER_001', 'nodifiUserId' => $nodifiCrmId],
                ]), 200),
                sfEmpty(), // Phase C1
                sfEmpty(), // Phase C2
                sfEmpty(), // Phase D1
                sfEmpty(), // Phase D2
                sfEmpty(), // Phase E1
                sfEmpty(), // Phase E2
            ]);

            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            $note = Note::where('external_id', 'SF_NOTE_LEAD_001')->first();

            expect($note)
                ->not->toBeNull()
                ->noteable_type->toBe('leads')
                ->noteable_id->toEqual($lead->id)
                ->public->toBeTrue()
                ->subject->toBe('Lead Note');
        });
    });

    // ─── Phase C: Individual notes via Account ────────────────────────────────

    describe('Phase C — individual notes via account', function () {
        it('imports individual notes matched by external_id (SF Account ID)', function () {
            [$group] = makeGroupWithManager();
            $sfAccountId = 'SF_ACCOUNT_IND_001';

            $individual = Individual::factory()
                ->ownedByBrokerGroup($group)
                ->withExternalId($sfAccountId)
                ->create();

            // No application or lead in this group — Phases A and B exit early without SF calls.
            // Phase C2 skipped — individual has external_id; no mycrm_id-only individuals exist.
            // Phase D1/D2 skipped — no organisations.
            // Phase E1 runs because the individual has external_id — returns nothing for account-contact lookup.
            // Phase E2 skipped — no mycrm_id-only individuals.
            Saloon::fake([
                sfAuth(),
                // Phase C1: match by external_id
                MockResponse::make(sfQueryResponse([
                    sfAccountFileNote('SF_NOTE_IND_001', $sfAccountId),
                ]), 200),
                MockResponse::make(sfQueryResponse([]), 200), // user resolution for C1
                // Phase E1: contact lookup for same external_id — returns nothing
                MockResponse::make(sfQueryResponse([]), 200),
            ]);

            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            $note = Note::where('external_id', 'SF_NOTE_IND_001')->first();

            expect($note)
                ->not->toBeNull()
                ->noteable_type->toBe('individuals')
                ->noteable_id->toEqual($individual->id);
        });

        it('imports individual notes matched by mycrm_id fallback when external_id is null', function () {
            [$group] = makeGroupWithManager();

            $individual = Individual::factory()
                ->ownedByBrokerGroup($group)
                ->create(['mycrm_id' => 98765, 'external_id' => null]);

            // No application/lead — A and B exit early.
            // Phase C1 skipped — no individuals with external_id.
            // Phase D1/D2 skipped — no organisations.
            // Phase E1 skipped — no individuals with external_id.
            // Phase E2: match by mycrm_id (contact fallback) — returns nothing (individual has no mycrm_id match here).
            // Actually E2 would query contact notes by mycrm_id — let it return empty.
            Saloon::fake([
                sfAuth(),
                // Phase C2: match by mycrm_id (account)
                MockResponse::make(sfQueryResponse([
                    sfAccountMyCrmFileNote('SF_NOTE_IND_MYCRM_001', 98765),
                ]), 200),
                MockResponse::make(sfQueryResponse([]), 200), // user resolution for C2
                // Phase E2: contact mycrm_id fallback — same individual qualifies; returns nothing
                MockResponse::make(sfQueryResponse([]), 200),
            ]);

            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            $note = Note::where('external_id', 'SF_NOTE_IND_MYCRM_001')->first();

            expect($note)
                ->not->toBeNull()
                ->noteable_type->toBe('individuals')
                ->noteable_id->toEqual($individual->id);
        });
    });

    // ─── Phase D: Organisation notes via Account ──────────────────────────────

    describe('Phase D — organisation notes via account', function () {
        it('imports organisation notes matched by external_id', function () {
            [$group] = makeGroupWithManager();
            $sfAccountId = 'SF_ACCOUNT_ORG_001';

            $organisation = Organisation::factory()
                ->ownedByBrokerGroup($group)
                ->withExternalId($sfAccountId)
                ->create();

            // No application/lead/individuals — A, B, C1, C2, E1, E2 all exit early.
            // Phase D2 skipped — organisation has external_id.
            Saloon::fake([
                sfAuth(),
                // Phase D1: match by external_id
                MockResponse::make(sfQueryResponse([
                    sfAccountFileNote('SF_NOTE_ORG_001', $sfAccountId),
                ]), 200),
                MockResponse::make(sfQueryResponse([]), 200), // user resolution for D1
            ]);

            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            $note = Note::where('external_id', 'SF_NOTE_ORG_001')->first();

            expect($note)
                ->not->toBeNull()
                ->noteable_type->toBe('organisations')
                ->noteable_id->toEqual($organisation->id);
        });

        it('imports organisation notes matched by mycrm_id fallback', function () {
            [$group] = makeGroupWithManager();

            $organisation = Organisation::factory()
                ->ownedByBrokerGroup($group)
                ->create(['mycrm_id' => 55555, 'external_id' => null]);

            // No application/lead/individuals — A, B, C1, C2, E1, E2 all exit early.
            // Phase D1 skipped — no organisations with external_id.
            Saloon::fake([
                sfAuth(),
                // Phase D2: match by mycrm_id
                MockResponse::make(sfQueryResponse([
                    sfAccountMyCrmFileNote('SF_NOTE_ORG_MYCRM_001', 55555),
                ]), 200),
                MockResponse::make(sfQueryResponse([]), 200), // user resolution for D2
            ]);

            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            $note = Note::where('external_id', 'SF_NOTE_ORG_MYCRM_001')->first();

            expect($note)
                ->not->toBeNull()
                ->noteable_type->toBe('organisations')
                ->noteable_id->toEqual($organisation->id);
        });
    });

    // ─── Phase E: Individual notes via Contact ────────────────────────────────

    describe('Phase E — individual notes via contact', function () {
        it('imports individual notes matched by contact external_id', function () {
            [$group] = makeGroupWithManager();
            $sfContactId = 'SF_CONTACT_001';

            $individual = Individual::factory()
                ->ownedByBrokerGroup($group)
                ->withExternalId($sfContactId)
                ->create();

            // No application/lead — A and B exit early without SF calls.
            // Phase C2 skipped — no mycrm_id-only individuals.
            // Phase D1/D2 skipped — no organisations.
            // Phase E2 skipped — no mycrm_id-only individuals.
            Saloon::fake([
                sfAuth(),
                // Phase C1: individual has external_id — returns nothing (no Account notes)
                MockResponse::make(sfQueryResponse([]), 200),
                // Phase E1: match by contact external_id
                MockResponse::make(sfQueryResponse([
                    sfContactFileNote('SF_NOTE_CONTACT_001', $sfContactId),
                ]), 200),
                MockResponse::make(sfQueryResponse([]), 200), // user resolution for E1
            ]);

            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            $note = Note::where('external_id', 'SF_NOTE_CONTACT_001')->first();

            expect($note)
                ->not->toBeNull()
                ->noteable_type->toBe('individuals')
                ->noteable_id->toEqual($individual->id);
        });

        it('imports individual notes matched by contact mycrm_id fallback', function () {
            [$group] = makeGroupWithManager();

            $individual = Individual::factory()
                ->ownedByBrokerGroup($group)
                ->create(['mycrm_id' => 77777, 'external_id' => null]);

            // No application/lead — A and B exit early without SF calls.
            // Phase C1 skipped — no individuals with external_id.
            // Phase D1/D2 skipped — no organisations.
            // Phase E1 skipped — no individuals with external_id.
            Saloon::fake([
                sfAuth(),
                // Phase C2: mycrm_id fallback via Account — returns nothing
                MockResponse::make(sfQueryResponse([]), 200),
                // Phase E2: match by contact mycrm_id
                MockResponse::make(sfQueryResponse([
                    sfContactMyCrmFileNote('SF_NOTE_CONTACT_MYCRM_001', 77777),
                ]), 200),
                MockResponse::make(sfQueryResponse([]), 200), // user resolution for E2
            ]);

            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            $note = Note::where('external_id', 'SF_NOTE_CONTACT_MYCRM_001')->first();

            expect($note)
                ->not->toBeNull()
                ->noteable_type->toBe('individuals')
                ->noteable_id->toEqual($individual->id);
        });
    });

    // ─── Idempotency ──────────────────────────────────────────────────────────

    describe('idempotency', function () {
        it('skips notes whose external_id already exists in the notes table', function () {
            [$group, $manager] = makeGroupWithManager();
            $application = Application::factory()->for($group, 'group')->create();

            // Pre-insert a note with the same SF ID.
            Note::factory()->forApplication($application)->create([
                'external_id' => 'SF_NOTE_DUPE_001',
                'created_by_id' => $manager->id,
            ]);

            Saloon::fake([
                sfAuth(),
                // Phase A: SF returns the same note again — should be skipped.
                MockResponse::make(sfQueryResponse([
                    sfApplicationFileNote('SF_NOTE_DUPE_001', $application->id),
                ]), 200),
                sfEmpty(), // Phase B
                sfEmpty(), // Phase C1
                sfEmpty(), // Phase C2
                sfEmpty(), // Phase D1
                sfEmpty(), // Phase D2
                sfEmpty(), // Phase E1
                sfEmpty(), // Phase E2
            ]);

            $countBefore = Note::count();

            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            expect(Note::count())->toBe($countBefore);
        });

        it('does not duplicate notes when run twice', function () {
            [$group, $manager] = makeGroupWithManager();
            $application = Application::factory()->for($group, 'group')->create();

            $nodifiCrmId = 'NODIFI_IDEM_'.$manager->id;
            $manager->update(['nodificrm_id' => $nodifiCrmId]);

            // First run.
            Saloon::fake(sfApplicationOnlySequence(
                phaseARecords: [sfApplicationFileNote('SF_NOTE_IDEM_001', $application->id, 'SF_USER_001')],
                userQueryResponse: sfUserQueryResponse([['sfId' => 'SF_USER_001', 'nodifiUserId' => $nodifiCrmId]]),
            ));

            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            expect(Note::where('external_id', 'SF_NOTE_IDEM_001')->count())->toBe(1);

            // Second run — SF returns same record; it should be skipped.
            Saloon::fake([
                sfAuth(),
                MockResponse::make(sfQueryResponse([
                    sfApplicationFileNote('SF_NOTE_IDEM_001', $application->id, 'SF_USER_001'),
                ]), 200),
                sfEmpty(), // Phase B
                sfEmpty(), // Phase C1
                sfEmpty(), // Phase C2
                sfEmpty(), // Phase D1
                sfEmpty(), // Phase D2
                sfEmpty(), // Phase E1
                sfEmpty(), // Phase E2
            ]);

            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            expect(Note::where('external_id', 'SF_NOTE_IDEM_001')->count())->toBe(1);
        });
    });

    // ─── Observer suppression ─────────────────────────────────────────────────

    describe('NoteObserver suppression', function () {
        it('does not dispatch webhook jobs when importing notes', function () {
            [$group, $manager] = makeGroupWithManager();
            $application = Application::factory()->for($group, 'group')->create();

            $nodifiCrmId = 'NODIFI_WH_'.$manager->id;
            $manager->update(['nodificrm_id' => $nodifiCrmId]);

            // Create an active webhook subscription so the observer would fire if not suppressed.
            WebhookSubscription::factory()->create([
                'group_id' => $group->id,
                'active' => true,
                'events' => [WebhookEvent::NoteCreated->value],
            ]);

            Saloon::fake(sfApplicationOnlySequence(
                phaseARecords: [
                    sfApplicationFileNote('SF_NOTE_WH_001', $application->id, 'SF_USER_001', [
                        'Is_Public__c' => true,
                    ]),
                ],
                userQueryResponse: sfUserQueryResponse([['sfId' => 'SF_USER_001', 'nodifiUserId' => $nodifiCrmId]]),
            ));

            Queue::fake();

            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            // The note was created.
            expect(Note::where('external_id', 'SF_NOTE_WH_001')->exists())->toBeTrue();

            // No webhook dispatch jobs were queued — the observer was suppressed via withoutEvents().
            Queue::assertNothingPushed();
        });
    });

    // ─── Salesforce pagination ────────────────────────────────────────────────

    describe('Salesforce pagination', function () {
        it('follows nextRecordsUrl to fetch all pages of results', function () {
            [$group, $manager] = makeGroupWithManager();
            $application = Application::factory()->for($group, 'group')->create();

            $nodifiCrmId = 'NODIFI_PAGED_'.$manager->id;
            $manager->update(['nodificrm_id' => $nodifiCrmId]);

            Saloon::fake([
                sfAuth(),
                // Phase A: first page — done = false, includes nextRecordsUrl.
                MockResponse::make([
                    'totalSize' => 2,
                    'done' => false,
                    'nextRecordsUrl' => '/services/data/v51.0/query/01gNEXT001',
                    'records' => [
                        sfApplicationFileNote('SF_NOTE_PAGE_001', $application->id, 'SF_USER_001'),
                    ],
                ], 200),
                // QueryMoreRequest follow-up for next page.
                MockResponse::make([
                    'totalSize' => 2,
                    'done' => true,
                    'records' => [
                        sfApplicationFileNote('SF_NOTE_PAGE_002', $application->id, 'SF_USER_001'),
                    ],
                ], 200),
                // User resolution (both notes share the same SF user).
                MockResponse::make(sfUserQueryResponse([
                    ['sfId' => 'SF_USER_001', 'nodifiUserId' => $nodifiCrmId],
                ]), 200),
                sfEmpty(), // Phase B
                sfEmpty(), // Phase C1
                sfEmpty(), // Phase C2
                sfEmpty(), // Phase D1
                sfEmpty(), // Phase D2
                sfEmpty(), // Phase E1
                sfEmpty(), // Phase E2
            ]);

            artisan('app:import-salesforce-file-notes', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            expect(Note::where('external_id', 'SF_NOTE_PAGE_001')->exists())->toBeTrue();
            expect(Note::where('external_id', 'SF_NOTE_PAGE_002')->exists())->toBeTrue();
        });
    });
});
