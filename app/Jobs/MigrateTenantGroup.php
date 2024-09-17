<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Application as Models;
use App\Models\Flex;
use App\Tenant;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MigrateTenantGroup implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    protected Models\Group $group;

    protected Models\Theme $theme;

    public function __construct(
        protected Tenant $source,
        protected Tenant $target,
        protected string $groupId,
        protected string $themeId,
        protected array $users = [],
        protected Collection $skippableUsers = new Collection([
            'developer',
        ]),
    ) {}

    public function handle(): void
    {
        $this->group = $this->source->run(fn () => Models\Group::with('users', 'organisation')->find($this->groupId));
        $this->theme = $this->target->run(fn () => Models\Theme::find($this->themeId));

        Log::info('Migrating data for group `{group}` from `{source}` to `{target}`...', [
            'group' => $this->group->name,
            'source' => $this->source->name,
            'target' => $this->target->name,
        ]);

        Model::unguard();

        Model::withoutEvents(fn () => $this
            ->migrateGroup()
            ->migrateUsers()
            ->migrateApplications()
        );
    }

    private function migrateGroup(): static
    {
        $this->target->run(function () {
            $this->migrate($this->group->organisation);

            $this->group->activeTheme()->associate($this->theme);
            $this->group->activeEmailTheme()->associate($this->theme);

            $this->group->original_tenant_id = $this->source->id;

            if ($this->group->slug == (int) ($this->group->slug)) {
                $this->group->slug = $this->group->id;
            }

            $this->migrate($this->group);
        });

        return $this;
    }

    private function migrateUsers(): static
    {
        $this->source->run(function () {
            Log::info('Migrating users from group `{group}`...', [
                'source' => $this->source->id,
                'target' => $this->target->id,
                'group' => $this->group->name,
            ]);

            $this->group->users()->with([
                'creator.defaultGroup.organisation',
                'defaultGroup.organisation',
                'userSetting',
                'roles',
                'quoteSettings',
            ])->lazy()->each(function (User $user) {
                $this->target->run(function () use ($user) {
                    if ($existing = User::firstWhere('username', $user->username)) {
                        $this->users[$user->id] = $existing->id;

                        return;
                    }

                    $this->migrateUser($user);

                    $this->group->users()->attach($user);
                });
            });
        });

        return $this;
    }

    private function migrateApplications(): static
    {
        $this->source->run(function () {
            Log::info('Migrating applications from group `{group}`...', [
                'source' => $this->source->id,
                'target' => $this->target->id,
                'group' => $this->group->name,
            ]);

            $this->group->applications()->with([
                'owner' => fn ($query) => $query->with('userSetting', 'quoteSettings', 'creator.defaultGroup', 'defaultGroup.organisation'),
                'creditOfficer' => fn ($query) => $query->with('creator.defaultGroup', 'defaultGroup.organisation'),
                'loan',
                'users' => fn ($query) => $query->with('creator.defaultGroup', 'defaultGroup.organisation'),
                'box',
                'purchases',
                'addresses',
                'occupancies',
                'people' => fn ($query) => $query->with('incomes', 'assets', 'liabilities', 'expenses', 'occupancies'),
                'references',
                'parts',
                'assets' => fn ($query) => $query->with('businesses', 'people', 'incomes', 'liabilities', 'expenses'),
                'businesses' => fn ($query) => $query->with('addresses', 'incomes', 'liabilities', 'expenses'),
                'liabilities',
                'incomes',
                'expenses.liabilities',
                'flowStatuses' => fn ($query) => $query->with('flow', 'stepStatuses.step', 'entity'),
                'sub',
                'bid',
                'bidLenders',
                'leads',
                'calculation',
                'quote',
                'mappingResults',
                'fileNotes',
                'eventLogs.client',
                'commitments' => fn ($query) => $query->with('terms.termGroups', 'committedPeople', 'committedBusinesses', 'committedUsers', 'committer'),
                'assisterSubmissions',
                'lenderSubmissions',
                'commercialEnquiry',
                'commercialScenarios' => fn ($query) => $query->with('commercialScenarioEntities.business', 'businesses'),
                'calculators' => fn ($query) => $query->with('analysis', 'businesses', 'people'),
                'creditPapers.user',
                'creditProposalDisclosures.lender',
                'privacyDisclosures.recipient',
            ])->lazy()->each(function (Models\Application $application) {
                Log::info('Migrating application `{application}`...', [
                    'source' => $this->source->id,
                    'target' => $this->target->id,
                    'application' => $application->id,
                ]);

                $this->target->run(function () use ($application) {
                    // If an application already exists in the target tenant with a GUID
                    // matching the from the source tenant, they should not be merged.
                    if (Models\Application::where('guid', $application->guid)->exists()) {
                        Log::info('Application with GUID `{guid}` already exists in target. Skipped.', [
                            'source' => $this->source->id,
                            'target' => $this->target->id,
                            'guid' => $application->guid,
                        ]);

                        return;
                    }

                    DB::transaction(function () use ($application) {
                        // Skip over applications owned by seeded users
                        if ($application->owner && $this->skippableUsers->contains($application->owner->username)) {
                            Log::info('Applications owned by `{owner}` should be skipped.', [
                                'owner' => $application->owner->username,
                            ]);

                            return;
                        }

                        // This application may exist in the group but be owned by a user not in the group i.e. admin
                        if ($application->owner) {
                            // If the user already exists on the tenant with a different ID
                            if (($owner = $this->resolveUser($application->owner))->id !== $application->owner_user_id) {
                                Log::info('Application owner `{owner}` ({owner_id}) already exists. Remapping.', [
                                    'source' => $this->source->id,
                                    'target' => $this->target->id,
                                    'owner' => $application->owner->username,
                                    'owner_id' => $application->owner_user_id,
                                    'new_owner_id' => $owner->id,
                                ]);

                                $application->owner()->associate($owner);
                            }

                            $this->migrateUser($application->owner);
                        }

                        if ($application->creditOfficer) {
                            if (($creditOfficer = $this->resolveUser($application->creditOfficer))->id !== $application->credit_officer_user_id) {
                                Log::info('Credit officer `{credit_officer}` ({credit_officer_id}) already exists. Remapping.', [
                                    'source' => $this->source->id,
                                    'target' => $this->target->id,
                                    'credit_officer' => $application->creditOfficer->username,
                                    'credit_officer_id' => $application->credit_officer_user_id,
                                    'new_credit_officer_id' => $creditOfficer->id,
                                ]);

                                $application->creditOfficer()->associate($creditOfficer);
                            }

                            $this->migrateUser($application->creditOfficer);
                        }

                        $this->migrate($application);

                        $migrated = $application->users->map(function (User $user) {
                            Log::info('Checking user `{username}` exists...', [
                                'username' => $user->username,
                            ]);

                            // We need to set this here, as `resolveUser` will overwrite it if it changes
                            $userId = $user->id;

                            if (($existing = $this->resolveUser($user))->id !== $userId) {
                                Log::info('Application user `{username}` ({user_id}) already exists. Remapping.', [
                                    'source' => $this->source->id,
                                    'target' => $this->target->id,
                                    'username' => $user->username,
                                    'user_id' => $userId,
                                    'new_user_id' => $existing->id,
                                ]);

                                return $existing;
                            }

                            $this->migrateUser($user);

                            return $user;
                        })->filter();

                        // Associate the user back to the application
                        $application->users()->sync($migrated);

                        $this->migrate($application->loan?->childParts);
                        $this->migrate($application->loan);
                        $this->migrate($application->box);
                        $this->migrate($application->purchases);

                        $this->migrate($application->addresses);
                        $this->migrate($application->references);

                        $this->migrateAssets($application->assets);
                        $this->migratePeople($application->people);
                        $this->migrateBusinesses($application->businesses);
                        $this->migrateCommitments($application->commitments);
                        $this->migrateCommercialEnquiry($application->commercialEnquiry);
                        $this->migrateCommercialScenarios($application->commercialScenarios);
                        $this->migrateCalculators($application->calculators);
                        $this->migrateCreditPapers($application->creditPapers);
                        $this->migrateCreditProposalDisclosures($application->creditProposalDisclosures);
                        $this->migratePrivacyDisclosures($application->privacyDisclosures);

                        $this->migrateAssets($application->assets);
                        $this->migrate($application->liabilities);
                        $this->migrate($application->incomes);
                        $this->migrate($application->expenses);

                        $application->expenses->each(function (Models\Expense $expense) {
                            $expense->liabilities()->sync($expense->liabilities->pluck('id'));
                        });

                        $this->migrateFlowStatuses($application->flowStatuses);

                        $this->migrate($application->parts);
                        $this->migrate($application->sub);
                        $this->migrate($application->bid);
                        $this->migrate($application->bidLenders);
                        $this->migrate($application->leads);
                        $this->migrate($application->calculation);
                        $this->migrate($application->quote);
                        $this->migrate($application->mappingResults);
                        $this->migrate($application->fileNotes);
                        $this->migrate($application->assisterSubmissions);
                        $this->migrate($application->lenderSubmission);
                    });
                });
            });
        });

        return $this;
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Asset>  $assets
     */
    private function migrateAssets(Collection $assets): void
    {
        $assets->each(function (Models\Asset $asset) {
            $this->migrateModel($asset);

            $this->migrate($asset->businesses);
            $this->migrate($asset->expenses);
            $this->migrate($asset->incomes);
            $this->migrate($asset->liabilities);
            $this->migrate($asset->people);

            $asset->businesses()->sync($asset->businesses->pluck('id'));
            $asset->expenses()->sync($asset->expenses->pluck('id'));
            $asset->incomes()->sync($asset->incomes->pluck('id'));
            $asset->liabilities()->sync($asset->liabilities->pluck('id'));
            $asset->people()->sync($asset->people->pluck('id'));
        });
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Business>  $businesses
     */
    private function migrateBusinesses(Collection $businesses): void
    {
        $businesses->each(function (Models\Business $business) {
            $this->migrateModel($business);

            $this->migrate($business->addresses);
            $this->migrate($business->incomes);
            $this->migrate($business->liabilities);
            $this->migrate($business->expenses);

            $business->addresses()->sync($business->addresses->pluck('id'));
            $business->incomes()->sync($business->incomes->pluck('id'));
            $business->liabilities()->sync($business->liabilities->pluck('id'));
            $business->expenses()->sync($business->expenses->pluck('id'));
        });
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Calculator>  $calculators
     */
    private function migrateCalculators(Collection $calculators): void
    {
        $calculators->each(function (Models\Calculator $calculator) {
            $this->migrate($calculator->businesses);
            $this->migrate($calculator->people);

            $this->migrate($calculator);
            $this->migrate($calculator->analysis);

            $calculator->businesses()->saveMany($calculator->businesses);
            $calculator->people()->saveMany($calculator->people);
        });
    }

    private function migrateCommercialEnquiry(?Models\CommercialEnquiry $commercialEnquiry): void
    {
        if (! $commercialEnquiry) {
            return;
        }

        $this->migrate($commercialEnquiry->primaryBank);

        $commercialEnquiry->alternativeLenders->each(fn (Models\Lender $lender) => $this->migrate($lender));
        $commercialEnquiry->alternativeLenders()->sync($commercialEnquiry->alternativeLenders->pluck('id'));

        $this->migrate($commercialEnquiry);
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\CommercialScenario>  $commercialScenarios
     */
    private function migrateCommercialScenarios(Collection $commercialScenarios): void
    {
        $commercialScenarios->each(function (Models\CommercialScenario $commercialScenario) {
            $this->migrate($commercialScenario->businesses);
            $this->migrate($commercialScenario);

            $commercialScenario->commercialScenarioEntities->each(function (Models\CommercialScenarioEntity $entity) {
                $this->migrate($entity->business);
                $this->migrate($entity);
            });

            $commercialScenario->commercialScenarioEntities()->saveMany($commercialScenario->commercialScenarioEntities);
            $commercialScenario->businesses()->sync($commercialScenario->businesses->pluck('id'));
        });
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\CreditPaper>  $creditPapers
     */
    private function migrateCreditPapers(Collection $creditPapers): void
    {
        $creditPapers->each(function (Models\CreditPaper $creditPaper) {
            $this->migrateUser($creditPaper->user);
            $this->migrate($creditPaper);
        });
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\CreditProposalDisclosure>  $creditProposalDisclosures
     */
    private function migrateCreditProposalDisclosures(Collection $creditProposalDisclosures): void
    {
        $creditProposalDisclosures->each(function (Models\CreditProposalDisclosure $creditProposalDisclosure) {
            $this->migrate($creditProposalDisclosure->lender);
            $this->migrate($creditProposalDisclosure);
        });
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Commitment>  $commitments
     */
    private function migrateCommitments(Collection $commitments): void
    {
        $commitments->each(function (Models\Commitment $commitment) {
            // Save the committer, seeing as they're directly attached to the commitment
            $this->migrate($this->resolveUser($commitment->committer));

            // Save the commitment
            $this->migrateModel($commitment);

            // Save the committed models
            $this->migrate($commitment->committedBusinesses);
            $this->migrate($commitment->committedPeople);
            $this->migrate(
                $committedUsers = $commitment->committedUsers->map(fn (User $user) => $this->resolveUser($user))
            );

            // Save the commitmentables
            $commitment->committedBusinesses()->saveMany($commitment->committedBusinesses);
            $commitment->committedPeople()->saveMany($commitment->committedPeople);
            $commitment->committedUsers()->saveMany($committedUsers);

            $terms = $commitment->terms->map(function (Models\Term $term) {
                $termGroups = $term->termGroups->map(function (Models\TermGroup $termGroup) {
                    // Because the slug is the unique constraint, but the ID may differ,
                    // we will need to find either the existing record in the target,
                    // or we need to create a new one using the old ID and map it.
                    if (! $targetTermGroup = Models\TermGroup::firstWhere('slug', $termGroup->slug)) {
                        $this->migrate($termGroup);

                        $targetTermGroup = $termGroup;
                    }

                    return $targetTermGroup;
                });

                // Likewise if the term exists in the target tenant, we need to rekey.
                if (! $targetTerm = Models\Term::firstWhere('slug', $term->slug)) {
                    $this->migrate($term);

                    $targetTerm = $term;
                }

                $targetTerm->termGroups()->saveMany($termGroups);

                return $targetTerm;
            });

            $commitment->terms()->saveMany($terms);
        });
    }

    private function migrateFlow(?Flex\Flow $flow): ?Flex\Flow
    {
        if (! $flow) {
            return null;
        }

        if (! $targetFlow = Flex\Flow::firstWhere('slug', $flow->slug)) {
            $this->migrate($flow);

            $targetFlow = $flow;
        }

        $targetFlow->steps->transform(function (Flex\Step $step) use ($targetFlow) {
            $step->flow_id = $targetFlow?->id;

            $this->migrate($step->layout);
            $this->migrate($step);

            return $step;
        });

        $targetFlow->statuses->each(function (Flex\FlowStatus $flowStatus) {
            $this->migrate($flowStatus);
        });

        return $targetFlow;
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Flex\FlowStatus>  $flowStatuses
     */
    private function migrateFlowStatuses(Collection $flowStatuses): void
    {
        $flowStatuses->each(function (Flex\FlowStatus $flowStatus) {
            // Flow
            $parent = $this->migrateFlow($flowStatus->flow->parentFlow);

            $flowStatus->flow->parent_flow_id = $parent?->id;

            $flow = $this->migrateFlow($flowStatus->flow);

            // In the event we have an existing flow on the target tenant for a slug
            // with a different ID snowflake, we'll need to update the flow here.
            $flowStatus->flow_id = $flow->id;

            // Entity
            $this->migrate($flowStatus);

            $flow->steps->each(fn (Flex\Step $step) => $flowStatus->stepStatuses()->save(Flex\StepStatus::make([
                'value' => 'pristine',
            ])->step()->associate($step)));
        });
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Person>  $people
     */
    private function migratePeople(Collection $people): void
    {
        $people->each(function (Models\Person $person) {
            $this->migrateModel($person);

            $this->migrate($person->incomes);
            $this->migrate($person->liabilities);
            $this->migrate($person->expenses);
            $this->migrate($person->occupancies);

            $person->incomes()->sync($person->incomes->pluck('id'));
            $person->liabilities()->sync($person->liabilities->pluck('id'));
            $person->expenses()->sync($person->expenses->pluck('id'));
        });
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\PrivacyDisclosure>  $privacyDisclosures
     */
    private function migratePrivacyDisclosures(Collection $privacyDisclosures): void
    {
        $privacyDisclosures->each(function (Models\PrivacyDisclosure $privacyDisclosure) {
            $this->migrate($privacyDisclosure->recipient);
            $this->migrate($privacyDisclosure);
        });
    }

    private function migrateUser(?User $user): void
    {
        if (! $user) {
            return;
        }

        if (isset($this->users[$user->id])) {
            return;
        }

        // Resolve the correct user for this tenant, accounting for username collisions
        $user = $this->resolveUser($user);

        Log::info('Migrating user `{username}` ({user_id})...', [
            'source' => $this->source->id,
            'target' => $this->target->id,
            'username' => $user->username,
            'user_id' => $user->id,
        ]);

        $this->migrate($user->creator?->defaultGroup?->organisation);
        $this->migrate($user->creator?->defaultGroup);
        $this->migrateUser($user->creator);

        $this->migrate($user->defaultGroup?->organisation);
        $this->migrate($user->defaultGroup);
        $this->migrate($user->userSetting);

        $this->migrate($user);

        $user->roles()->sync($user->roles->pluck('id'));

        $user->quoteSettings()->saveMany($user->quoteSettings);
    }

    private function migrate(Collection|Model|null $migratable): void
    {
        match (true) {
            $migratable instanceof Collection => $this->migrateCollection($migratable),
            $migratable instanceof Model => $this->migrateModel($migratable),
            default => null,
        };
    }

    private function migrateCollection(Collection $collection): void
    {
        $collection->filter()->each(function (Model $model) {
            $this->migrateModel($model);
        });
    }

    private function migrateModel(?Model $model): void
    {
        if (! $model) {
            return;
        }

        Log::info('Processing {model} with ID `{id}`', [
            'source' => $this->source->id,
            'target' => $this->target->id,
            'model' => $model::class,
            'id' => $model->id,
        ]);

        if ($this->target->run(fn () => $model->newModelQuery()->where('id', $model->id)->exists())) {
            Log::info('{model} model with ID `{id}` exists in target. Skipping.', [
                'source' => $this->source->id,
                'target' => $this->target->id,
                'model' => $model::class,
                'id' => $model->id,
            ]);

            return;
        }

        Log::info('Creating new `{model}` model with ID `{id}`.', [
            'source' => $this->source->id,
            'target' => $this->target->id,
            'model' => $model::class,
            'id' => $model->id,
        ]);

        // Remove ephemeral laravel_through_key property that
        // Eloquent uses but does not actually exist in DB.
        $model->__unset('laravel_through_key');

        // Force Eloquent to save all the fields again
        $model->exists = false;

        // We want to preserve existing timestamps
        Model::withoutTimestamps(fn () => $model->save());
    }

    private function resolveUser(User $user): User
    {
        unset($user->name);

        // We already identified this user and mapped them
        if (isset($this->users[$user->id])) {
            // Return the passed user model, mapping the new ID to the class
            return tap($user, fn (User $user) => $user->id = $this->users[$user->id]);
        }

        // If the user exists with a different ID, add the mapping, return the existing user
        if ($existing = User::firstWhere([
            'username' => $user->username,
            ['id', '<>', $user->id],
        ])) {
            Log::info('User `{old_user_id}` already exists in tenant `{target}` as `{new_user_id}`. Remapping.', [
                'source' => $this->source->id,
                'target' => $this->target->id,
                'old_user_id' => $user->id,
                'new_user_id' => $existing->id,
            ]);

            $this->users[$user->id] = $existing->id;

            unset($existing->name);

            return $existing;
        }

        return $user;
    }
}
