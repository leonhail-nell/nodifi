<?php

declare(strict_types=1);

use App\Enums\Crm;
use App\Enums\RequestHeader;
use App\ExternalApi\Enums\ExternalApiScopes;
use App\ExternalApi\Http\Controllers\CreateIndividualController;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ExternalApi', 'ExternalApi-Crm');

describe(CreateIndividualController::class, function () {
    it('requires authentication', function () {
        postJson(route('external-api:individuals.store'))
            ->assertUnauthorized();
    });

    it('requires authorisation scope', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: []);

        postJson(route('external-api:individuals.store'))
            ->assertForbidden();
    });

    it('requires individual create scope', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: [
            'testing',
        ]);

        postJson(route('external-api:individuals.store'))
            ->assertForbidden();
    });

    it('creates individuals for authorised client', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::IndividualsCreate->value,
        ]);

        /** @var \App\Models\Application\Group */
        $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);

        /** @var \App\User */
        $user = User::factory()
            ->active()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->create();

        postJson(route('external-api:individuals.store'), [
            'firstName' => 'John',
            'lastName' => 'Doe',
            'email' => 'john.doe@example.com',
        ], [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', fn (AssertableJson $json) => $json
                    ->where('firstName', 'John')
                    ->where('lastName', 'Doe')
                    ->where('email', 'john.doe@example.com')
                    ->has('brokerGroup', fn (AssertableJson $json) => $json
                        ->where('id', $group->id)
                        ->where('name', $group->name)
                    )
                    ->etc()
                )
            );

        expect(Individual::where('first_name', 'John')->where('last_name', 'Doe')->exists())->toBeTrue();
    });

    it('sets the owner of the individual to the client', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::IndividualsCreate->value,
        ]);

        /** @var \App\Models\Application\Group */
        $group = Group::factory()->hasAttached($client)->newcrm()->create();

        /** @var \App\User */
        $user = User::factory()
            ->active()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->create([
                'first_name' => 'Test',
                'last_name' => 'User',
                'email' => 'test.user@example.test',
            ]);

        postJson(route('external-api:individuals.store'), [
            'firstName' => 'John',
            'lastName' => 'Doe',
            'email' => 'john.doe@example.com',
        ], [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', fn (AssertableJson $json) => $json
                    ->has('owner', fn (AssertableJson $json) => $json
                        ->where('id', $user->id)
                        ->where('name', 'Test User')
                        ->where('email', 'test.user@example.test')
                    )
                    ->etc()
                )
            );

        expect(Individual::where('first_name', 'John')->where('last_name', 'Doe')->exists())->toBeTrue();
    });

    it('returns conflict when duplicates exist and not acknowledged', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::IndividualsCreate->value,
        ]);

        /** @var \App\Models\Application\Group */
        $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);

        /** @var \App\User */
        $user = User::factory()
            ->active()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->create();

        $group->individuals()->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
        ]);

        postJson(route('external-api:individuals.store'), [
            'firstName' => 'Jane',
            'lastName' => 'Smith',
            'duplicatesAcknowledged' => false,
        ], [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
            ->assertStatus(409)
            ->assertJsonValidationErrors([
                'individual' => 'Duplicates exist for the provided details and have not been acknowledged.',
            ]);
    });

    it('creates individual when duplicates acknowledged', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::IndividualsCreate->value,
        ]);

        /** @var \App\Models\Application\Group */
        $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);

        /** @var \App\User */
        $user = User::factory()
            ->active()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->create();

        $group->individuals()->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
        ]);

        postJson(route('external-api:individuals.store'), [
            'firstName' => 'Jane',
            'lastName' => 'Smith',
            'duplicatesAcknowledged' => true,
        ], [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', fn (AssertableJson $json) => $json
                    ->where('firstName', 'Jane')
                    ->where('lastName', 'Smith')
                    ->has('brokerGroup', fn (AssertableJson $json) => $json
                        ->where('id', $group->id)
                        ->where('name', $group->name)
                    )
                    ->etc()
                )
            );

        expect(Individual::where([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
        ])->count())->toBe(2);
    });

    it('creates only for client-linked groups', function () {
        $client = test()->createClient();

        Passport::actingAsClient($client, [
            ExternalApiScopes::IndividualsCreate->value,
        ]);

        $group = Group::factory()
            ->hasAttached($client)
            ->create();

        $unlinkedGroup = Group::factory()->create();

        $user = User::factory()->active()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->create();

        postJson(route('external-api:individuals.store'), [
            'firstName' => 'Test',
            'lastName' => 'User',
        ], [
            RequestHeader::NodifiGroupId->value => $unlinkedGroup->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])->assertForbidden()->assertJson(fn (AssertableJson $json) => $json->where('message', 'Group or user inaccessible.'));
    });

    it('prevents creation for non-NewCRM groups', function (?Crm $crm) {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::IndividualsCreate->value,
        ]);

        /** @var \App\Models\Application\Group */
        $group = Group::factory()->hasAttached($client)->create(['crm' => $crm]);

        /** @var \App\User */
        $user = User::factory()
            ->active()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->create();

        postJson(route('external-api:individuals.store'), [
            'firstName' => 'John',
            'lastName' => 'Doe',
            'email' => 'john.doe@example.com',
        ], [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'group' => "Individual creation is not available on this endpoint for your group's CRM.",
            ]);
    })->with([
        Crm::MyCRM,
        Crm::NodifiCRM,
        Crm::PSP,
        null,
    ]);
});
