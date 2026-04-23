<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Crm\Actions\EnrichIndividualFromPerson;
use App\Crm\Actions\EnrichOrganisationFromBusiness;
use App\Crm\Actions\FindMatchingIndividualForPerson;
use App\Crm\Actions\FindMatchingOrganisationForBusiness;
use App\Crm\Actions\SaveIndividualFromPerson;
use App\Crm\Actions\SaveOrganisationFromBusiness;
use App\Crm\Individuals\Exceptions\UnacknowledgedDuplicateIndividualException;
use App\Crm\Organisations\Exceptions\UnacknowledgedDuplicateOrganisationException;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

use function Laravel\Prompts\progress;

class ReconcileApplicationContactsCommand extends Command
{
    protected $signature = 'crm:reconcile-application-contacts
                            {groupId : The broker group ID to reconcile}
                            {--commit : Execute changes (default is dry-run)}';

    protected $description = 'Match unlinked application People/Businesses to existing CRM Individuals/Organisations, creating new records where needed.';

    public function handle(
        FindMatchingIndividualForPerson $findMatchingIndividual,
        FindMatchingOrganisationForBusiness $findMatchingOrganisation,
        EnrichIndividualFromPerson $enrichIndividualFromPerson,
        EnrichOrganisationFromBusiness $enrichOrganisationFromBusiness,
        SaveIndividualFromPerson $saveIndividualFromPerson,
        SaveOrganisationFromBusiness $saveOrganisationFromBusiness,
    ): int {
        $group = Group::find($this->argument('groupId'));

        if (! $group) {
            $this->error("Group [{$this->argument('groupId')}] not found.");

            return Command::FAILURE;
        }

        $commit = $this->option('commit');

        if (! $commit) {
            $this->line('<fg=yellow>Dry run — no changes will be made. Use --commit to execute.</>');
        }

        // Resolve the group fallback owner once — used when an application has no
        // active owner. A group must always have at least one user.
        $fallbackOwner = $group->users()->where('active', true)->first()
            ?? $group->users()->first()
            ?? throw new RuntimeException("Group [{$group->id}] has no users — cannot resolve a fallback owner.");

        // ── Phase 1: Discover unlinked records ─────────────────────────────
        $unlinkedPeople = $this->discoverUnlinkedPeople($group);
        $unlinkedBusinesses = $this->discoverUnlinkedBusinesses($group);

        // Load CRM records once — matchers iterate these in-memory collections.
        // Newly created Individuals/Organisations are pushed onto these collections
        // so that cross-run deduplication works without re-querying.
        $individuals = Individual::where('owning_broker_group_id', $group->id)->get();
        $organisations = Organisation::where('owning_broker_group_id', $group->id)->get();

        // ── Phase 2 & 4: Initial matching ──────────────────────────────────
        $matchedPeople = collect();
        $ambiguousPeople = collect();
        $unmatchedPeople = collect();

        foreach ($unlinkedPeople as $person) {
            $outcome = $findMatchingIndividual->__invoke($person, $individuals);

            if ($outcome->isMatched()) {
                $matchedPeople->push(['person' => $person, 'individual' => $outcome->individual]);
            } elseif ($outcome->isAmbiguous()) {
                $ambiguousPeople->push(['person' => $person, 'candidates' => $outcome->candidates]);
            } else {
                $unmatchedPeople->push($person);
            }
        }

        $matchedBusinesses = collect();
        $ambiguousBusinesses = collect();
        $unmatchedBusinesses = collect();

        foreach ($unlinkedBusinesses as $business) {
            $outcome = $findMatchingOrganisation->__invoke($business, $organisations);

            if ($outcome->isMatched()) {
                $matchedBusinesses->push(['business' => $business, 'organisation' => $outcome->organisation]);
            } elseif ($outcome->isAmbiguous()) {
                $ambiguousBusinesses->push(['business' => $business, 'candidates' => $outcome->candidates]);
            } else {
                $unmatchedBusinesses->push($business);
            }
        }

        // ── Phase 5: Execute (commit mode only) ────────────────────────────
        $createdPeople = collect();
        $erroredPeople = collect();
        $createdBusinesses = collect();
        $erroredBusinesses = collect();

        if ($commit) {
            DB::transaction(function () use (
                $matchedPeople,
                $unmatchedPeople,
                $matchedBusinesses,
                $unmatchedBusinesses,
                $individuals,
                $organisations,
                $fallbackOwner,
                $group,
                $findMatchingIndividual,
                $findMatchingOrganisation,
                $enrichIndividualFromPerson,
                $enrichOrganisationFromBusiness,
                $saveIndividualFromPerson,
                $saveOrganisationFromBusiness,
                &$ambiguousPeople,
                &$ambiguousBusinesses,
                &$createdPeople,
                &$erroredPeople,
                &$createdBusinesses,
                &$erroredBusinesses,
            ) {
                // Link + enrich matched people
                if ($matchedPeople->isNotEmpty()) {
                    progress(
                        label: 'Linking matched people',
                        steps: $matchedPeople,
                        callback: function (array $item) use ($enrichIndividualFromPerson): void {
                            $item['person']->forceFill(['individual_id' => $item['individual']->id])->save();
                            $enrichIndividualFromPerson->__invoke($item['individual'], $item['person']);
                        },
                    );
                }

                // Cross-run dedup + create for unmatched people (Phase 3)
                if ($unmatchedPeople->isNotEmpty()) {
                    progress(
                        label: 'Processing unmatched people',
                        steps: $unmatchedPeople,
                        callback: function (
                            Person $person,
                        ) use (
                            $findMatchingIndividual,
                            $enrichIndividualFromPerson,
                            $saveIndividualFromPerson,
                            $fallbackOwner,
                            $group,
                            $individuals,
                            &$ambiguousPeople,
                            &$createdPeople,
                            &$erroredPeople,
                            &$matchedPeople,
                        ): void {
                            $outcome = $findMatchingIndividual->__invoke($person, $individuals);

                            if ($outcome->isMatched()) {
                                // Matched to an Individual created earlier in this run
                                assert($outcome->individual !== null);
                                $person->forceFill(['individual_id' => $outcome->individual->id])->save();
                                $enrichIndividualFromPerson->__invoke($outcome->individual, $person);
                                $matchedPeople->push(['person' => $person, 'individual' => $outcome->individual]);
                            } elseif ($outcome->isAmbiguous()) {
                                // Multiple Individuals created earlier in this run tie at the highest score
                                $ambiguousPeople->push(['person' => $person, 'candidates' => $outcome->candidates]);
                            } else {
                                try {
                                    $owner = $this->resolveOwnerForApplication($person->application, $fallbackOwner);
                                    $individual = $saveIndividualFromPerson->__invoke(
                                        person: $person,
                                        owner: $owner,
                                        ownerGroup: $group,
                                        duplicateChecked: true,
                                    );
                                    $individuals->push($individual);
                                    $createdPeople->push($person);
                                } catch (UnacknowledgedDuplicateIndividualException $e) {
                                    $erroredPeople->push([
                                        'type' => 'Person',
                                        'record' => $person,
                                        'reason' => $e->getMessage(),
                                    ]);
                                }
                            }
                        },
                    );
                }

                // Link + enrich matched businesses
                if ($matchedBusinesses->isNotEmpty()) {
                    progress(
                        label: 'Linking matched businesses',
                        steps: $matchedBusinesses,
                        callback: function (array $item) use ($enrichOrganisationFromBusiness): void {
                            $item['business']->forceFill(['organisation_id' => $item['organisation']->id])->save();
                            $enrichOrganisationFromBusiness->__invoke($item['organisation'], $item['business']);
                        },
                    );
                }

                // Cross-run dedup + create for unmatched businesses (Phase 4 cont.)
                if ($unmatchedBusinesses->isNotEmpty()) {
                    progress(
                        label: 'Processing unmatched businesses',
                        steps: $unmatchedBusinesses,
                        callback: function (
                            Business $business,
                        ) use (
                            $findMatchingOrganisation,
                            $enrichOrganisationFromBusiness,
                            $saveOrganisationFromBusiness,
                            $fallbackOwner,
                            $group,
                            $organisations,
                            &$ambiguousBusinesses,
                            &$createdBusinesses,
                            &$erroredBusinesses,
                            &$matchedBusinesses,
                        ): void {
                            $outcome = $findMatchingOrganisation->__invoke($business, $organisations);

                            if ($outcome->isMatched()) {
                                assert($outcome->organisation !== null);
                                $business->forceFill(['organisation_id' => $outcome->organisation->id])->save();
                                $enrichOrganisationFromBusiness->__invoke($outcome->organisation, $business);
                                $matchedBusinesses->push(['business' => $business, 'organisation' => $outcome->organisation]);
                            } elseif ($outcome->isAmbiguous()) {
                                // Multiple Organisations created earlier in this run tie at the highest score
                                $ambiguousBusinesses->push(['business' => $business, 'candidates' => $outcome->candidates]);
                            } else {
                                try {
                                    $owner = $this->resolveOwnerForApplication($business->application, $fallbackOwner);
                                    $organisation = $saveOrganisationFromBusiness->__invoke(
                                        business: $business,
                                        owner: $owner,
                                        ownerGroup: $group,
                                        duplicateChecked: true,
                                    );
                                    $organisations->push($organisation);
                                    $createdBusinesses->push($business);
                                } catch (UnacknowledgedDuplicateOrganisationException $e) {
                                    $erroredBusinesses->push([
                                        'type' => 'Business',
                                        'record' => $business,
                                        'reason' => $e->getMessage(),
                                    ]);
                                }
                            }
                        },
                    );
                }
            });
        }

        // ── Phase 6: Report ────────────────────────────────────────────────
        $this->renderPeopleReport(
            matched: $matchedPeople->count(),
            created: $commit ? $createdPeople->count() : $unmatchedPeople->count(),
            ambiguous: $ambiguousPeople->count(),
            errors: $erroredPeople->count(),
        );

        $this->renderBusinessesReport(
            matched: $matchedBusinesses->count(),
            created: $commit ? $createdBusinesses->count() : $unmatchedBusinesses->count(),
            ambiguous: $ambiguousBusinesses->count(),
            errors: $erroredBusinesses->count(),
        );

        if ($ambiguousPeople->isNotEmpty()) {
            $this->line('');
            $this->line('<fg=yellow>Ambiguous People (manual review required)</>');
            $this->table(
                ['Person ID', 'Application ID', 'Name', 'Candidate Individual IDs'],
                $ambiguousPeople->map(fn ($item) => [
                    $item['person']->id,
                    $item['person']->application_id,
                    trim("{$item['person']->first_name} {$item['person']->last_name}"),
                    $item['candidates']->pluck('id')->implode(', '),
                ])->toArray()
            );
        }

        if ($ambiguousBusinesses->isNotEmpty()) {
            $this->line('');
            $this->line('<fg=yellow>Ambiguous Businesses (manual review required)</>');
            $this->table(
                ['Business ID', 'Application ID', 'Name', 'Candidate Organisation IDs'],
                $ambiguousBusinesses->map(fn ($item) => [
                    $item['business']->id,
                    $item['business']->application_id,
                    (string) ($item['business']->business_legal_name ?? ''),
                    $item['candidates']->pluck('id')->implode(', '),
                ])->toArray()
            );
        }

        $allErrors = $erroredPeople->merge($erroredBusinesses);

        if ($allErrors->isNotEmpty()) {
            $this->line('');
            $this->line('<fg=red>Errors (manual review required)</>');
            $this->table(
                ['Type', 'Record ID', 'Reason'],
                $allErrors->map(fn ($item) => [
                    $item['type'],
                    $item['record']->id,
                    $item['reason'],
                ])->toArray()
            );
        }

        return Command::SUCCESS;
    }

    /**
     * Discover People in the group with no linked Individual, sorted richest-first.
     *
     * @return Collection<int, Person>
     */
    private function discoverUnlinkedPeople(Group $group): Collection
    {
        return Person::whereHas('application', fn ($q) => $q->where('group_id', $group->id))
            ->whereNull('individual_id')
            ->with('application.owner')
            ->get()
            ->sortByDesc(fn (Person $person) => (
                (filled($person->email) ? 1 : 0) +
                (filled($person->mobile_phone) ? 1 : 0) +
                (filled($person->other_phone) ? 1 : 0)
            ))
            ->values();
    }

    /**
     * Discover Businesses in the group with no linked Organisation.
     *
     * @return Collection<int, Business>
     */
    private function discoverUnlinkedBusinesses(Group $group): Collection
    {
        return Business::whereHas('application', fn ($q) => $q->where('group_id', $group->id))
            ->whereNull('organisation_id')
            ->with('application.owner')
            ->get();
    }

    /**
     * Resolve the owner for an application, falling back to the pre-loaded group owner.
     */
    private function resolveOwnerForApplication(?Application $application, User $fallbackOwner): User
    {
        $applicationOwner = $application?->owner;

        if ($applicationOwner?->active) {
            return $applicationOwner;
        }

        return $fallbackOwner;
    }

    private function renderPeopleReport(int $matched, int $created, int $ambiguous, int $errors): void
    {
        $this->line('');
        $this->line('<fg=blue>People Reconciliation</>');
        $this->table(
            ['', ''],
            [
                ['Matched', $matched],
                ['Created', $created],
                ['Ambiguous', $ambiguous],
                ['Errors', $errors],
                ['Total', $matched + $created + $ambiguous + $errors],
            ]
        );
    }

    private function renderBusinessesReport(int $matched, int $created, int $ambiguous, int $errors): void
    {
        $this->line('');
        $this->line('<fg=blue>Businesses Reconciliation</>');
        $this->table(
            ['', ''],
            [
                ['Matched', $matched],
                ['Created', $created],
                ['Ambiguous', $ambiguous],
                ['Errors', $errors],
                ['Total', $matched + $created + $ambiguous + $errors],
            ]
        );
    }
}
