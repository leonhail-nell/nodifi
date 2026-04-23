<?php

declare(strict_types=1);

use App\Console\Commands\ReconcileApplicationContactsCommand;
use App\Jobs\Crm\SyncIndividualWithMyCrmJob;
use App\Jobs\Crm\SyncOrganisationWithMyCrmJob;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use Illuminate\Support\Facades\Bus;
use Tests\TenantedTestCase;

use function Pest\Laravel\artisan;

uses(TenantedTestCase::class);

// ─── Helpers ──────────────────────────────────────────────────────────────────

/**
 * Create a group with an active owner user and an application belonging to it.
 * Returns [$group, $owner, $application].
 */
function makeGroupWithApplication(): array
{
    $group = Group::factory()->newcrm()->canOwnApplications()->create();
    $owner = User::factory()->active()->create(['default_group_id' => $group->id]);
    $group->users()->attach($owner);
    $application = Application::factory()->create([
        'group_id' => $group->id,
        'owner_user_id' => $owner->id,
    ]);

    return [$group, $owner, $application];
}

// ─── Command scaffold tests ───────────────────────────────────────────────────

describe(ReconcileApplicationContactsCommand::class, function () {
    describe('command scaffolding', function () {
        it('fails when the group does not exist', function () {
            artisan('crm:reconcile-application-contacts', ['groupId' => 99999999])
                ->assertExitCode(1);
        });

        it('succeeds with no unlinked records', function () {
            [$group] = makeGroupWithApplication();

            artisan('crm:reconcile-application-contacts', ['groupId' => $group->id])
                ->assertExitCode(0);
        });

        it('outputs a dry-run notice without --commit', function () {
            [$group] = makeGroupWithApplication();

            artisan('crm:reconcile-application-contacts', ['groupId' => $group->id])
                ->expectsOutputToContain('Dry run')
                ->assertExitCode(0);
        });

        it('does not output a dry-run notice with --commit', function () {
            [$group] = makeGroupWithApplication();

            $output = artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ]);

            $output->doesntExpectOutputToContain('Dry run');
            $output->assertExitCode(0);
        });
    });

    // ─── Dry-run (no --commit) ────────────────────────────────────────────────

    describe('dry-run mode', function () {
        it('does not link a matched person in dry-run mode', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            $individual = Individual::factory()->ownedByBrokerGroup($group)->create([
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'email' => null,
                'phone' => null,
            ]);

            $person = Person::factory()->for($application)->create([
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'email' => null,
                'mobile_phone' => null,
                'individual_id' => null,
            ]);

            artisan('crm:reconcile-application-contacts', ['groupId' => $group->id])
                ->assertExitCode(0);

            expect($person->fresh()->individual_id)->toBeNull();
        });

        it('does not create a new individual for an unmatched person in dry-run mode', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            Person::factory()->for($application)->create([
                'first_name' => 'New',
                'last_name' => 'Person',
                'email' => null,
                'mobile_phone' => null,
                'individual_id' => null,
            ]);

            $countBefore = Individual::count();

            artisan('crm:reconcile-application-contacts', ['groupId' => $group->id])
                ->assertExitCode(0);

            expect(Individual::count())->toBe($countBefore);
        });

        it('does not link a matched business in dry-run mode', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            $organisation = Organisation::factory()->ownedByBrokerGroup($group)->create([
                'legal_name' => 'Acme Corp Pty Ltd',
                'abn' => null,
                'acn' => null,
            ]);

            $business = Business::factory()->for($application)->create([
                'business_legal_name' => 'Acme Corp Pty Ltd',
                'abn_number' => null,
                'acn_number' => null,
                'organisation_id' => null,
            ]);

            artisan('crm:reconcile-application-contacts', ['groupId' => $group->id])
                ->assertExitCode(0);

            expect($business->fresh()->organisation_id)->toBeNull();
        });
    });

    // ─── Commit mode: People ──────────────────────────────────────────────────

    describe('commit mode — people', function () {
        it('links a matched person to the individual', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            $individual = Individual::factory()->ownedByBrokerGroup($group)->create([
                'first_name' => 'Alice',
                'last_name' => 'Walker',
                'email' => null,
                'phone' => null,
            ]);

            $person = Person::factory()->for($application)->create([
                'first_name' => 'Alice',
                'last_name' => 'Walker',
                'email' => null,
                'mobile_phone' => null,
                'individual_id' => null,
            ]);

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            expect($person->fresh()->individual_id)->toBe($individual->id);
        });

        it('enriches the individual from the matched person on commit', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            $individual = Individual::factory()->ownedByBrokerGroup($group)->create([
                'first_name' => 'Alice',
                'last_name' => 'Walker',
                'email' => null,
                'phone' => null,
            ]);

            Person::factory()->for($application)->create([
                'first_name' => 'Alice',
                'last_name' => 'Walker',
                'email' => 'alice@example.test',
                'mobile_phone' => null,
                'individual_id' => null,
            ]);

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            expect($individual->fresh()->email)->toBe('alice@example.test');
        });

        it('creates a new individual for an unmatched person', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            $countBefore = Individual::count();

            $person = Person::factory()->for($application)->create([
                'first_name' => 'Brand',
                'last_name' => 'New',
                'email' => null,
                'mobile_phone' => null,
                'other_phone' => null,
                'individual_id' => null,
            ]);

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            expect(Individual::count())->toBe($countBefore + 1);
            expect($person->fresh()->individual_id)->not->toBeNull();
        });

        it('cross-run deduplication: second unmatched person matches the individual created for the first', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            // Two people with the same name, no existing individual.
            // After the first creates an Individual, the second should match it.
            $person1 = Person::factory()->for($application)->create([
                'first_name' => 'Twin',
                'last_name' => 'Jones',
                'email' => 'twin@example.test',
                'mobile_phone' => null,
                'other_phone' => null,
                'individual_id' => null,
            ]);

            $person2 = Person::factory()->for($application)->create([
                'first_name' => 'Twin',
                'last_name' => 'Jones',
                'email' => null,
                'mobile_phone' => null,
                'other_phone' => null,
                'individual_id' => null,
            ]);

            $countBefore = Individual::count();

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            // Only one new Individual created despite two unmatched people
            expect(Individual::count())->toBe($countBefore + 1);

            // Both people now share the same individual
            $freshId1 = $person1->fresh()->individual_id;
            $freshId2 = $person2->fresh()->individual_id;

            expect($freshId1)->not->toBeNull();
            expect($freshId1)->toBe($freshId2);
        });

        it('treats a person as ambiguous when cross-run creations produce tied candidates', function () {
            // No pre-existing Individuals. All three people are unmatched in Phase 2.
            // Richness sort: A (email) → B (email) → C (no email).
            // Cross-run loop:
            //   Person A creates Individual A.
            //   Person B's email conflicts with Individual A → disqualified → creates Individual B.
            //   Person C re-runs: finds Individual A (score 0, C has no email) and Individual B
            //   (score 0, C has no email) → tied → ambiguous, not a creation candidate.
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            Person::factory()->for($application)->create([
                'first_name' => 'Same',
                'last_name' => 'Name',
                'email' => 'person.a@example.test',
                'mobile_phone' => null,
                'other_phone' => null,
                'individual_id' => null,
            ]);

            Person::factory()->for($application)->create([
                'first_name' => 'Same',
                'last_name' => 'Name',
                'email' => 'person.b@example.test',
                'mobile_phone' => null,
                'other_phone' => null,
                'individual_id' => null,
            ]);

            $personC = Person::factory()->for($application)->create([
                'first_name' => 'Same',
                'last_name' => 'Name',
                'email' => null,
                'mobile_phone' => null,
                'other_phone' => null,
                'individual_id' => null,
            ]);

            $countBefore = Individual::count();

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            // Two Individuals created (for A and B), not three
            expect(Individual::count())->toBe($countBefore + 2);
            // Person C must not have been linked
            expect($personC->fresh()->individual_id)->toBeNull();
        });

        it('skips ambiguous people and lists them in output', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            // Two identical Individuals — matching is ambiguous
            Individual::factory()->ownedByBrokerGroup($group)->create([
                'first_name' => 'Ambig',
                'last_name' => 'Uous',
                'email' => null,
                'phone' => null,
            ]);
            Individual::factory()->ownedByBrokerGroup($group)->create([
                'first_name' => 'Ambig',
                'last_name' => 'Uous',
                'email' => null,
                'phone' => null,
            ]);

            $person = Person::factory()->for($application)->create([
                'first_name' => 'Ambig',
                'last_name' => 'Uous',
                'email' => null,
                'mobile_phone' => null,
                'individual_id' => null,
            ]);

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])
                ->expectsOutputToContain('Ambiguous People')
                ->expectsOutputToContain((string) $application->id)
                ->assertExitCode(0);

            // Person must not have been linked
            expect($person->fresh()->individual_id)->toBeNull();
        });

        it('processes a mix of matched and unmatched people in a single run', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            $individual = Individual::factory()->ownedByBrokerGroup($group)->create([
                'first_name' => 'Matched',
                'last_name' => 'One',
                'email' => null,
                'phone' => null,
            ]);

            $matchedPerson = Person::factory()->for($application)->create([
                'first_name' => 'Matched',
                'last_name' => 'One',
                'email' => null,
                'mobile_phone' => null,
                'individual_id' => null,
            ]);

            $unmatchedPerson = Person::factory()->for($application)->create([
                'first_name' => 'Unmatched',
                'last_name' => 'Two',
                'email' => null,
                'mobile_phone' => null,
                'other_phone' => null,
                'individual_id' => null,
            ]);

            $countBefore = Individual::count();

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            expect($matchedPerson->fresh()->individual_id)->toBe($individual->id);
            expect($unmatchedPerson->fresh()->individual_id)->not->toBeNull();
            expect(Individual::count())->toBe($countBefore + 1);
        });

        it('only processes people belonging to the specified group', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();
            [$otherGroup, , $otherApplication] = makeGroupWithApplication();

            $countBefore = Individual::count();

            // Person in the other group — should be ignored
            Person::factory()->for($otherApplication)->create([
                'first_name' => 'Other',
                'last_name' => 'Group',
                'email' => null,
                'mobile_phone' => null,
                'individual_id' => null,
            ]);

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            // No Individuals should have been created
            expect(Individual::count())->toBe($countBefore);
        });

        it('ignores people already linked to an individual', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            $individual = Individual::factory()->ownedByBrokerGroup($group)->create([
                'first_name' => 'Already',
                'last_name' => 'Linked',
                'email' => null,
                'phone' => null,
            ]);

            // A second Individual with the same name — if the whereNull('individual_id')
            // guard were removed, the person would be re-processed and become ambiguous
            // (two candidates) or reassigned to the wrong Individual.
            Individual::factory()->ownedByBrokerGroup($group)->create([
                'first_name' => 'Already',
                'last_name' => 'Linked',
                'email' => null,
                'phone' => null,
            ]);

            $person = Person::factory()->for($application)->create([
                'first_name' => 'Already',
                'last_name' => 'Linked',
                'individual_id' => $individual->id,
            ]);

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            // The person's individual_id must remain pointing at the original Individual —
            // not cleared, not reassigned to the second one, not re-processed at all.
            expect($person->fresh()->individual_id)->toBe($individual->id);
        });

        it('dispatches a sync job after enriching a matched individual', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            $individual = Individual::factory()->ownedByBrokerGroup($group)->create([
                'first_name' => 'Sync',
                'last_name' => 'Me',
                'email' => null,
                'phone' => null,
            ]);

            Person::factory()->for($application)->create([
                'first_name' => 'Sync',
                'last_name' => 'Me',
                'email' => 'sync@example.test',
                'mobile_phone' => null,
                'individual_id' => null,
            ]);

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            Bus::assertDispatched(function (SyncIndividualWithMyCrmJob $job) use ($individual) {
                expect($job->individual->is($individual))->toBeTrue();

                return true;
            });
        });
    });

    // ─── Commit mode: Businesses ──────────────────────────────────────────────

    describe('commit mode — businesses', function () {
        it('links a matched business to the organisation', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            $organisation = Organisation::factory()->ownedByBrokerGroup($group)->create([
                'legal_name' => 'Matched Corp Pty Ltd',
                'abn' => null,
                'acn' => null,
            ]);

            $business = Business::factory()->for($application)->create([
                'business_legal_name' => 'Matched Corp Pty Ltd',
                'abn_number' => null,
                'acn_number' => null,
                'organisation_id' => null,
            ]);

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            expect($business->fresh()->organisation_id)->toBe($organisation->id);
        });

        it('enriches the organisation from the matched business on commit', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            $organisation = Organisation::factory()->ownedByBrokerGroup($group)->create([
                'legal_name' => 'Enrich Corp Pty Ltd',
                'abn' => null,
                'acn' => null,
                'business_name' => null,
            ]);

            Business::factory()->for($application)->create([
                'business_legal_name' => 'Enrich Corp Pty Ltd',
                'registered_business_name' => 'Enrich Corp',
                'abn_number' => null,
                'acn_number' => null,
                'organisation_id' => null,
            ]);

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            expect($organisation->fresh()->business_name)->toBe('Enrich Corp');
        });

        it('creates a new organisation for an unmatched business', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            $countBefore = Organisation::count();

            $business = Business::factory()->for($application)->create([
                'business_legal_name' => 'Brand New Org',
                'abn_number' => '12345678901',
                'acn_number' => null,
                'business_phone_number' => null,
                'organisation_id' => null,
            ]);

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            expect(Organisation::count())->toBe($countBefore + 1);
            expect($business->fresh()->organisation_id)->not->toBeNull();
        });

        it('skips ambiguous businesses and lists them in output', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            // Two organisations with the same legal name, no ABN/ACN — ambiguous
            Organisation::factory()->ownedByBrokerGroup($group)->create([
                'legal_name' => 'Duplicate Corp',
                'abn' => null,
                'acn' => null,
            ]);
            Organisation::factory()->ownedByBrokerGroup($group)->create([
                'legal_name' => 'Duplicate Corp',
                'abn' => null,
                'acn' => null,
            ]);

            $business = Business::factory()->for($application)->create([
                'business_legal_name' => 'Duplicate Corp',
                'abn_number' => null,
                'acn_number' => null,
                'organisation_id' => null,
            ]);

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])
                ->expectsOutputToContain('Ambiguous Businesses')
                ->expectsOutputToContain((string) $application->id)
                ->assertExitCode(0);

            expect($business->fresh()->organisation_id)->toBeNull();
        });

        it('treats a business as ambiguous when cross-run creations produce tied candidates', function () {
            // No pre-existing Organisations. All three businesses are unmatched in Phase 2.
            // Business A (has ABN) creates Organisation A.
            // Business B (has a different ABN) — ABN conflicts with Organisation A → disqualified
            // → creates Organisation B.
            // Business C (name-only) re-runs: finds Organisation A (legal name matches, +2) and
            // Organisation B (legal name matches, +2) → tied → ambiguous, not a creation candidate.
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            Business::factory()->for($application)->create([
                'business_legal_name' => 'Shared Name Corp',
                'abn_number' => '11111111111',
                'acn_number' => null,
                'business_phone_number' => null,
                'organisation_id' => null,
            ]);

            Business::factory()->for($application)->create([
                'business_legal_name' => 'Shared Name Corp',
                'abn_number' => '22222222222',
                'acn_number' => null,
                'business_phone_number' => null,
                'organisation_id' => null,
            ]);

            $businessC = Business::factory()->for($application)->create([
                'business_legal_name' => 'Shared Name Corp',
                'abn_number' => null,
                'acn_number' => null,
                'business_phone_number' => null,
                'organisation_id' => null,
            ]);

            $countBefore = Organisation::count();

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            // Two Organisations created (for A and B), not three
            expect(Organisation::count())->toBe($countBefore + 2);
            // Business C must not have been linked
            expect($businessC->fresh()->organisation_id)->toBeNull();
        });

        it('dispatches a sync job after enriching a matched organisation', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            $organisation = Organisation::factory()->ownedByBrokerGroup($group)->create([
                'legal_name' => 'Sync Org Pty Ltd',
                'abn' => null,
                'acn' => null,
                'website' => null,
            ]);

            Business::factory()->for($application)->create([
                'business_legal_name' => 'Sync Org Pty Ltd',
                'website' => 'https://syncorg.example.test',
                'abn_number' => null,
                'acn_number' => null,
                'organisation_id' => null,
            ]);

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            Bus::assertDispatched(function (SyncOrganisationWithMyCrmJob $job) use ($organisation) {
                expect($job->organisation->is($organisation))->toBeTrue();

                return true;
            });
        });

        it('only processes businesses belonging to the specified group', function () {
            Bus::fake();

            [$group] = makeGroupWithApplication();
            [, , $otherApplication] = makeGroupWithApplication();

            $countBefore = Organisation::count();

            Business::factory()->for($otherApplication)->create([
                'business_legal_name' => 'Other Group Biz',
                'abn_number' => '11111111111',
                'organisation_id' => null,
            ]);

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            expect(Organisation::count())->toBe($countBefore);
        });

        it('ignores businesses already linked to an organisation', function () {
            Bus::fake();

            [$group, , $application] = makeGroupWithApplication();

            $organisation = Organisation::factory()->ownedByBrokerGroup($group)->create([
                'legal_name' => 'Already Linked Corp',
                'abn' => null,
                'acn' => null,
            ]);

            // A second Organisation with the same name — if the whereNull('organisation_id')
            // guard were removed, the business would be re-processed and become ambiguous
            // (two candidates) or reassigned to the wrong Organisation.
            Organisation::factory()->ownedByBrokerGroup($group)->create([
                'legal_name' => 'Already Linked Corp',
                'abn' => null,
                'acn' => null,
            ]);

            $business = Business::factory()->for($application)->create([
                'business_legal_name' => 'Already Linked Corp',
                'abn_number' => null,
                'acn_number' => null,
                'organisation_id' => $organisation->id,
            ]);

            artisan('crm:reconcile-application-contacts', [
                'groupId' => $group->id,
                '--commit' => true,
            ])->assertExitCode(0);

            // The business's organisation_id must remain pointing at the original Organisation —
            // not cleared, not reassigned to the second one, not re-processed at all.
            expect($business->fresh()->organisation_id)->toBe($organisation->id);
        });
    });
});
