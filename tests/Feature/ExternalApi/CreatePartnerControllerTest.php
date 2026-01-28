<?php

declare(strict_types=1);

use App\Enums\Crm;
use App\Enums\Platform;
use App\Enums\RequestHeader;
use App\ExternalApi\Enums\ExternalApiScopes;
use App\ExternalApi\Http\Controllers\CreatePartnerController;
use App\Models\Application\Group;
use App\Models\Application\PlatformDomain;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ExternalApi', 'ExternalApi-Partners');

describe(CreatePartnerController::class, function () {
    it('requires authentication', function () {
        postJson(route('external-api:partners.store'), [
            'externalId' => 'test-external-id',
            'name' => 'Test Partner',
        ])->assertUnauthorized();
    });

    it('requires authorisation scope', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: []);

        postJson(route('external-api:partners.store'), [
            'externalId' => 'test-external-id',
            'name' => 'Test Partner',
        ], [
            RequestHeader::NodifiGroupId->value => Group::factory()->create()->id,
        ])->assertForbidden();
    });

    it('requires create scope', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: [
            'testing',
        ]);

        postJson(route('external-api:partners.store'), [
            'externalId' => 'test-external-id',
            'name' => 'Test Partner',
        ], [
            RequestHeader::NodifiGroupId->value => Group::factory()->create()->id,
        ])->assertForbidden();
    });

    it('requires group header', function () {
        $client = test()->createClient();

        Passport::actingAsClient(client: $client, scopes: [
            ExternalApiScopes::PartnersCreate->value,
        ]);

        postJson(route('external-api:partners.store'), [
            'externalId' => 'test-external-id',
            'name' => 'Test Partner',
        ])->assertForbidden()->assertJson(fn (AssertableJson $json) => $json->where('message', 'Missing request headers.'));
    });

    it('validates required fields', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::PartnersCreate->value,
        ]);

        $destinationGroup = $client->groups()->save(
            Group::factory()->canOwnApplications()->make()
        );

        postJson(route('external-api:partners.store'), [], [
            RequestHeader::NodifiGroupId->value => $destinationGroup->id,
        ])->assertStatus(422)->assertJsonValidationErrors(['externalId', 'name']);
    });

    it('validates name max length', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::PartnersCreate->value,
        ]);

        $destinationGroup = $client->groups()->save(
            Group::factory()->canOwnApplications()->make()
        );

        postJson(route('external-api:partners.store'), [
            'externalId' => 'test-external-id',
            'name' => str_repeat('a', 256),
        ], [
            RequestHeader::NodifiGroupId->value => $destinationGroup->id,
        ])->assertStatus(422)->assertJsonValidationErrors(['name']);
    });

    it('creates partner for authorised client with nodificrm destination', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::PartnersCreate->value,
        ]);

        $destinationGroup = $client->groups()->saveQuietly(
            Group::factory()->canOwnApplications()->nodifiCrm()->make()
        );

        PlatformDomain::factory()->introducer()->for($destinationGroup)->create([
            'domain' => 'some-test.introducer.test',
        ]);

        $response = postJson(route('external-api:partners.store'), [
            'externalId' => 'test-external-id',
            'name' => 'Test Partner',
        ], [
            RequestHeader::NodifiGroupId->value => $destinationGroup->id,
        ])
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', fn (AssertableJson $json) => $json
                    ->where('externalId', 'test-external-id')
                    ->where('name', 'Test Partner')
                    ->where('domain', 'some-test.introducer.test')
                    ->has('id')
                    ->has('brokerGroup', fn (AssertableJson $json) => $json
                        ->where('id', $destinationGroup->id)
                        ->where('name', $destinationGroup->name)
                    )
                )
            );

        assertDatabaseHas('groups', [
            'destination_group_id' => $destinationGroup->id,
            'name' => 'Test Partner',
            'platform' => Platform::IntroducerPortal,
            'active' => true,
            'crm' => null,
            'nodificrm_id' => 'test-external-id',
            'mycrm_id' => null,
        ]);

        assertDatabaseMissing('platform_domains', [
            'group_id' => $response->json('data.id'),
        ]);
    });

    it('creates partner for authorised client with mycrm destination', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::PartnersCreate->value,
        ]);

        $destinationGroup = $client->groups()->save(
            Group::factory()->canOwnApplications()->mycrm()->make()
        );

        PlatformDomain::factory()->introducer()->for($destinationGroup)->create([
            'domain' => 'some-test.introducer.test',
        ]);

        $response = postJson(route('external-api:partners.store'), [
            'externalId' => 'test-external-id',
            'name' => 'Test Partner',
        ], [
            RequestHeader::NodifiGroupId->value => $destinationGroup->id,
        ])
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', fn (AssertableJson $json) => $json
                    ->where('externalId', 'test-external-id')
                    ->where('name', 'Test Partner')
                    ->where('domain', 'some-test.introducer.test')
                    ->has('id')
                    ->has('brokerGroup', fn (AssertableJson $json) => $json
                        ->where('id', $destinationGroup->id)
                        ->where('name', $destinationGroup->name)
                    )
                )
            );

        assertDatabaseHas('groups', [
            'destination_group_id' => $destinationGroup->id,
            'name' => 'Test Partner',
            'platform' => Platform::IntroducerPortal,
            'active' => true,
            'crm' => null,
            'nodificrm_id' => null,
            'mycrm_id' => 'test-external-id',
        ]);

        assertDatabaseMissing('platform_domains', [
            'group_id' => $response->json('data.id'),
        ]);
    });

    it('only allows client-linked destination groups', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: [
            ExternalApiScopes::PartnersCreate->value,
        ]);

        $destinationGroup = Group::factory()->canOwnApplications()->create();

        postJson(route('external-api:partners.store'), [
            'externalId' => 'test-external-id',
            'name' => 'Test Partner',
        ], [
            RequestHeader::NodifiGroupId->value => $destinationGroup->id,
        ])->assertForbidden()->assertJson(fn (AssertableJson $json) => $json->where('message', 'Group or user inaccessible.'));
    });

    it('disallows duplicate partner for a broker group', function (Crm $crm) {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::PartnersCreate->value,
        ]);

        $destinationGroup = $client->groups()->save(
            Group::factory()->canOwnApplications()->make([
                'crm' => $crm,
            ])
        );

        $field = $crm === Crm::MyCRM ? 'mycrm_id' : 'nodificrm_id';

        Group::factory()->introducer()->create([
            'destination_group_id' => $destinationGroup->id,
            $field => 'test-external-id',
            'active' => true,
        ]);

        postJson(route('external-api:partners.store'), [
            'externalId' => 'test-external-id',
            'name' => 'Test Partner',
        ], [
            RequestHeader::NodifiGroupId->value => $destinationGroup->id,
        ])->assertStatus(422)->assertJsonValidationErrors([
            'externalId' => 'This partner already exists for this broker.',
        ]);
    })->with([
        'MyCRM' => [Crm::MyCRM],
        'NodifiCRM' => [Crm::NodifiCRM],
        'NewCRM' => [Crm::NewCRM],
    ]);

    it('allows duplicate partner for a different broker group', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::PartnersCreate->value,
        ]);

        $destinationGroup = $client->groups()->save(
            Group::factory()->canOwnApplications()->nodifiCrm()->make()
        );

        Group::factory()->introducer()->create([
            'destination_group_id' => Group::factory()->canOwnApplications()->mycrm(),
            'mycrm_id' => 'test-external-id',
            'active' => true,
        ]);

        postJson(route('external-api:partners.store'), [
            'externalId' => 'test-external-id',
            'name' => 'Test Partner',
        ], [
            RequestHeader::NodifiGroupId->value => $destinationGroup->id,
        ])->assertCreated();
    });
});
