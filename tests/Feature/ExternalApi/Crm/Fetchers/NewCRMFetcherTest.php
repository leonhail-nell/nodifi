<?php

declare(strict_types=1);

use App\ExternalApi\Crm\Fetchers\NewCRMFetcher;
use App\ExternalApi\Http\Resources\IndividualResource;
use App\ExternalApi\Http\Resources\OrganisationResource;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\RoleName;
use App\Role;
use App\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('ExternalApi', 'ExternalApi-Crm');

describe(NewCRMFetcher::class, function () {
    describe('Fetch individual', function () {
        it('fetches an individual from the database', function () {
            $group = Group::factory()->create();
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();
            $individual = Individual::factory()->for($group, 'owningBrokerGroup')->create([
                'first_name' => 'Jane',
                'last_name' => 'Doe',
            ]);

            $resource = app(NewCRMFetcher::class)->fetchIndividual($user, (string) $individual->id);

            expect($resource)
                ->toBeInstanceOf(IndividualResource::class)
                ->and($resource->resource->id)->toBe($individual->id)
                ->and($resource->resource->first_name)->toBe('Jane')
                ->and($resource->resource->last_name)->toBe('Doe');
        });

        it('throws ModelNotFoundException when individual does not exist', function () {
            $user = User::factory()->active()->create();

            app(NewCRMFetcher::class)->fetchIndividual($user, '99999');
        })->throws(ModelNotFoundException::class);

        it('throws AuthorizationException when user cannot view individual', function () {
            $userGroup = Group::factory()->create();
            $otherGroup = Group::factory()->create();

            $user = User::factory()->active()->for($userGroup, 'defaultGroup')->hasAttached($userGroup)->create();
            $individual = Individual::factory()->for($otherGroup, 'owningBrokerGroup')->create();

            app(NewCRMFetcher::class)->fetchIndividual($user, (string) $individual->id);
        })->throws(AuthorizationException::class);

        it('allows admin users to view any individual', function () {
            $adminRole = Role::factory()->create(['name' => RoleName::Admin->value]);
            $userGroup = Group::factory()->create();
            $otherGroup = Group::factory()->create();

            $user = User::factory()
                ->active()
                ->for($userGroup, 'defaultGroup')
                ->hasAttached($userGroup)
                ->hasAttached($adminRole)
                ->create();

            $individual = Individual::factory()->for($otherGroup, 'owningBrokerGroup')->create();

            $resource = app(NewCRMFetcher::class)->fetchIndividual($user, (string) $individual->id);

            expect($resource)->toBeInstanceOf(IndividualResource::class);
        });

        it('allows tenant app manager users to view any individual', function () {
            $managerRole = Role::factory()->create(['name' => RoleName::TenantAppManager->value]);
            $userGroup = Group::factory()->create();
            $otherGroup = Group::factory()->create();

            $user = User::factory()
                ->active()
                ->for($userGroup, 'defaultGroup')
                ->hasAttached($userGroup)
                ->hasAttached($managerRole)
                ->create();

            $individual = Individual::factory()->for($otherGroup, 'owningBrokerGroup')->create();

            $resource = app(NewCRMFetcher::class)->fetchIndividual($user, (string) $individual->id);

            expect($resource)->toBeInstanceOf(IndividualResource::class);
        });
    });

    describe('Fetch organisation', function () {
        it('fetches an organisation from the database', function () {
            $group = Group::factory()->create();
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();
            $organisation = Organisation::factory()->for($group, 'owningBrokerGroup')->create([
                'kind_id' => Kinds\Business::company(),
                'legal_name' => 'Example Pty Ltd',
            ]);

            $resource = app(NewCRMFetcher::class)->fetchOrganisation($user, (string) $organisation->id);

            expect($resource)
                ->toBeInstanceOf(OrganisationResource::class)
                ->and($resource->resource->id)->toBe($organisation->id)
                ->and($resource->resource->legal_name)->toBe('Example Pty Ltd');
        });

        it('throws ModelNotFoundException when organisation does not exist', function () {
            $user = User::factory()->active()->create();

            app(NewCRMFetcher::class)->fetchOrganisation($user, '99999');
        })->throws(ModelNotFoundException::class);

        it('throws AuthorizationException when user cannot view organisation', function () {
            $userGroup = Group::factory()->create();
            $otherGroup = Group::factory()->create();

            $user = User::factory()->active()->for($userGroup, 'defaultGroup')->hasAttached($userGroup)->create();
            $organisation = Organisation::factory()->for($otherGroup, 'owningBrokerGroup')->create();

            app(NewCRMFetcher::class)->fetchOrganisation($user, (string) $organisation->id);
        })->throws(AuthorizationException::class);

        it('allows admin users to view any organisation', function () {
            $adminRole = Role::factory()->create(['name' => RoleName::Admin->value]);
            $userGroup = Group::factory()->create();
            $otherGroup = Group::factory()->create();

            $user = User::factory()
                ->active()
                ->for($userGroup, 'defaultGroup')
                ->hasAttached($userGroup)
                ->hasAttached($adminRole)
                ->create();

            $organisation = Organisation::factory()->for($otherGroup, 'owningBrokerGroup')->create();

            $resource = app(NewCRMFetcher::class)->fetchOrganisation($user, (string) $organisation->id);

            expect($resource)->toBeInstanceOf(OrganisationResource::class);
        });

        it('allows tenant app manager users to view any organisation', function () {
            $managerRole = Role::factory()->create(['name' => RoleName::TenantAppManager->value]);
            $userGroup = Group::factory()->create();
            $otherGroup = Group::factory()->create();

            $user = User::factory()
                ->active()
                ->for($userGroup, 'defaultGroup')
                ->hasAttached($userGroup)
                ->hasAttached($managerRole)
                ->create();

            $organisation = Organisation::factory()->for($otherGroup, 'owningBrokerGroup')->create();

            $resource = app(NewCRMFetcher::class)->fetchOrganisation($user, (string) $organisation->id);

            expect($resource)->toBeInstanceOf(OrganisationResource::class);
        });
    });
});
