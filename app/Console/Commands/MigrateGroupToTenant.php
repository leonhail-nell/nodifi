<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Console\Commands\Concerns\InteractsWithTenants;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialEnquiry;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\Commitment;
use App\Models\Application\CreditPaper;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use App\Models\Application\Term;
use App\Models\Application\TermGroup;
use App\Models\Application\Theme;
use App\Models\Flex\Flow;
use App\Models\Flex\FlowStatus;
use App\Models\Flex\Step;
use App\Models\Flex\StepStatus;
use App\Tenant;
use App\User;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use function Laravel\Prompts\error;
use function Laravel\Prompts\search;
use function Laravel\Prompts\select;
use function Laravel\Prompts\spin;

class MigrateGroupToTenant extends Command
{
    use InteractsWithTenants;

    /**
     * The name and signature of the console command.
     */
    protected $signature = 'tenants:migrate-group';

    /**
     * The console command description.
     */
    protected $description = 'Migrate a tenant group, its users, and all its application data to another tenant.';

    protected Collection $skippableUsers;

    protected Tenant $source;

    protected Tenant $target;

    protected Group $group;

    protected Theme $theme;

    protected array $users;

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->source = $this->askForTenant('Which tenant are you moving the group from?');
        $this->target = $this->askForTenant('Which tenant are you moving the group to?');

        $this->skippableUsers = collect([
            'developer',
        ]);

        if ($this->source->is($this->target)) {
            error('Source and target cannot be the same tenant.');

            return static::INVALID;
        }

        $this->group = $this->source->run(function () {
            return Group::with([
                'organisation',
                'activeTheme',
                'activeEmailTheme',
            ])->firstWhere('id', search(
                label: 'Which group are you moving?',
                placeholder: 'e.g. LMG Asset Finance',
                options: fn (string $value) => strlen($value) > 0
                    ? Group::where('name', 'like', "{$value}%")->pluck('name', 'id')->all()
                    : []
            ));
        });

        $this->theme = $this->target->run(fn () => Theme::find(select(
            label: 'Which theme should the group use as its default?',
            options: array_filter(($this->group->activeTheme?->pluck('name', 'id')->all() ?: []) + Theme::pluck('name', 'id')->all()),
            hint: 'Leave blank for tenant default'
        ))) ?: $this->defaultTheme();

        // We need to unguard models in order to preserve IDs when moving records between tenants
        Model::unguard();

        // Don't fire any events; no side effects please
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

            $this->migrate($this->group);
        });

        return $this;
    }

    private function migrateUsers(): static
    {
        $this->source->run(function () {
            spin(
                callback: fn () => $this->group->users()->with([
                    'userSetting',
                    'roles',
                    'quoteSettings',
                    'eventLogs',
                ])->lazy()->each(function (User $user) {
                    $this->target->run(function () use ($user) {
                        if ($existing = User::firstWhere('username', $user->username)) {
                            $this->users[$user->id] = $existing->id;

                            return;
                        }

                        $this->migrateUser($user);
                    });
                }),
                message: 'Migrating group users...'
            );
        });

        return $this;
    }

    private function migrateApplications(): static
    {
        $this->source->run(function () {
            spin(
                callback: fn () => $this->group->applications()->with([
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
                    'expenses',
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
                ])->lazy()->each(function (Application $application) {
                    Log::info('Migrating application `{application}`...', [
                        'source' => $this->source->id,
                        'target' => $this->target->id,
                        'application' => $application->id,
                    ]);

                    $this->target->run(function () use ($application) {
                        // Skip over applications owned by seeded users
                        if ($application->owner && $this->skippableUsers->contains($application->owner->username)) {
                            Log::info('Applications owned by `{owner}` should be skipped.', [
                                'owner' => $application->owner->username,
                            ]);

                            return;
                        }

                        DB::transaction(function () use ($application) {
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

                            $this->migrate($application->loan->childParts);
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
                }),
                message: 'Migrating group applications...'
            );
        });

        return $this;
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Asset>  $assets
     */
    private function migrateAssets(Collection $assets): void
    {
        $assets->each(function (Asset $asset) {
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
        $businesses->each(function (Business $business) {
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
        $calculators->each(function (Calculator $calculator) {
            $this->migrate($calculator->businesses);
            $this->migrate($calculator->people);

            $this->migrate($calculator);
            $this->migrate($calculator->analysis);

            $calculator->businesses()->saveMany($calculator->businesses);
            $calculator->people()->saveMany($calculator->people);
        });
    }

    private function migrateCommercialEnquiry(?CommercialEnquiry $commercialEnquiry): void
    {
        if (! $commercialEnquiry) {
            return;
        }

        $this->migrate($commercialEnquiry->primaryBank);

        $commercialEnquiry->alternativeLenders->each(fn (Lender $lender) => $this->migrate($lender));
        $commercialEnquiry->alternativeLenders()->sync($commercialEnquiry->alternativeLenders->pluck('id'));

        $this->migrate($commercialEnquiry);
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\CommercialScenario>  $commercialScenarios
     */
    private function migrateCommercialScenarios(Collection $commercialScenarios): void
    {
        $commercialScenarios->each(function (CommercialScenario $commercialScenario) {
            $this->migrate($commercialScenario->businesses);
            $this->migrate($commercialScenario);

            $commercialScenario->commercialScenarioEntities->each(function (CommercialScenarioEntity $entity) {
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
        $creditPapers->each(function (CreditPaper $creditPaper) {
            $this->migrateUser($creditPaper->user);
            $this->migrate($creditPaper);
        });
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\CreditProposalDisclosure>  $creditProposalDisclosures
     */
    private function migrateCreditProposalDisclosures(Collection $creditProposalDisclosures): void
    {
        $creditProposalDisclosures->each(function (CreditProposalDisclosure $creditProposalDisclosure) {
            $this->migrate($creditProposalDisclosure->lender);
            $this->migrate($creditProposalDisclosure);
        });
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Commitment>  $commitments
     */
    private function migrateCommitments(Collection $commitments): void
    {
        $commitments->each(function (Commitment $commitment) {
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

            $terms = $commitment->terms->map(function (Term $term) {
                $termGroups = $term->termGroups->map(function (TermGroup $termGroup) {
                    // Because the slug is the unique constraint, but the ID may differ,
                    // we will need to find either the existing record in the target,
                    // or we need to create a new one using the old ID and map it.
                    if (! $targetTermGroup = TermGroup::firstWhere('slug', $termGroup->slug)) {
                        $this->migrate($termGroup);

                        $targetTermGroup = $termGroup;
                    }

                    return $targetTermGroup;
                });

                // Likewise if the term exists in the target tenant, we need to rekey.
                if (! $targetTerm = Term::firstWhere('slug', $term->slug)) {
                    $this->migrate($term);

                    $targetTerm = $term;
                }

                $targetTerm->termGroups()->saveMany($termGroups);

                return $targetTerm;
            });

            $commitment->terms()->saveMany($terms);
        });
    }

    private function migrateFlow(?Flow $flow): ?Flow
    {
        if (! $flow) {
            return null;
        }

        if (! $targetFlow = Flow::firstWhere('slug', $flow->slug)) {
            $this->migrate($flow);

            $targetFlow = $flow;
        }

        $targetFlow->steps->transform(function (Step $step) use ($targetFlow) {
            $step->flow_id = $targetFlow?->id;

            $this->migrate($step->layout);
            $this->migrate($step);

            return $step;
        });

        $targetFlow->statuses->each(function (FlowStatus $flowStatus) {
            $this->migrate($flowStatus);
        });

        return $targetFlow;
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Flex\FlowStatus>  $flowStatuses
     */
    private function migrateFlowStatuses(Collection $flowStatuses): void
    {
        $flowStatuses->each(function (FlowStatus $flowStatus) {
            // Flow
            $parent = $this->migrateFlow($flowStatus->flow->parentFlow);

            $flowStatus->flow->parent_flow_id = $parent?->id;

            $flow = $this->migrateFlow($flowStatus->flow);

            // In the event we have an existing flow on the target tenant for a slug
            // with a different ID snowflake, we'll need to update the flow here.
            $flowStatus->flow_id = $flow->id;

            // Entity
            $this->migrate($flowStatus);

            $flow->steps->each(fn (Step $step) => $flowStatus->stepStatuses()->save(StepStatus::make([
                'value' => 'pristine',
            ])->step()->associate($step)));
        });
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Person>  $people
     */
    private function migratePeople(Collection $people): void
    {
        $people->each(function (Person $person) {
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
        $privacyDisclosures->each(function (PrivacyDisclosure $privacyDisclosure) {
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

        // Add the user to the observed users array to prevent running this stuff again
        $this->users[$user->id] = $user->id;

        Log::info('Migrating user `{username}` ({user_id})...', [
            'source' => $this->source->id,
            'target' => $this->target->id,
            'username' => $user->username,
            'user_id' => $user->id,
        ]);

        $this->migrate($user->creator?->defaultGroup?->organisation);
        $this->migrate($user->creator?->defaultGroup);
        $this->migrate($user->creator);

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

            return $existing;
        }

        // User does not exist, add them to the mapping to prevent running the exist query repeatedly
        $this->users[$user->id] = $user->id;

        return $user;
    }

    private function defaultTheme(): Theme
    {
        return $this->target->run(fn () => Theme::firstWhere('slug', match ($this->source->name) {
            'Loan Market' => 'loan-market-c',
            default => 'lmg',
        }));
    }
}
