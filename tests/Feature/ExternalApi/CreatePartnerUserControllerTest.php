<?php

declare(strict_types=1);

use App\Enums\Platform;
use App\Enums\RequestHeader;
use App\ExternalApi\Enums\ExternalApiScopes;
use App\ExternalApi\Http\Controllers\CreatePartnerUserController;
use App\Models\Application\Group;
use App\Models\Application\PlatformDomain;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ExternalApi', 'ExternalApi-Partners');

describe(CreatePartnerUserController::class, function () {
    it('requires authentication', function () {
        postJson(route('external-api:partners.users.store', ['partner' => Group::factory()->create()->id]), [
            'externalId' => 'test-external-id',
            'firstName' => 'John',
            'lastName' => 'Doe',
            'email' => 'john.doe@example.com',
        ])->assertUnauthorized();
    });

    it('requires authorisation scope', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: []);
        postJson(route('external-api:partners.users.store', ['partner' => Group::factory()->create()->id]), [
            'externalId' => 'test-external-id',
            'firstName' => 'John',
            'lastName' => 'Doe',
            'email' => 'john.doe@example.com',
        ], [
            RequestHeader::NodifiGroupId->value => Group::factory()->create()->id,
        ])->assertForbidden();
    });

    it('requires create scope', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: [
            'testing',
        ]);

        postJson(route('external-api:partners.users.store', ['partner' => Group::factory()->create()->id]), [
            'externalId' => 'test-external-id',
            'firstName' => 'John',
            'lastName' => 'Doe',
            'email' => 'john.doe@example.com',
        ], [
            RequestHeader::NodifiGroupId->value => Group::factory()->create()->id,
        ])->assertForbidden();
    });

    it('requires group header', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::PartnersCreate->value,
        ]);

        postJson(route('external-api:partners.users.store', ['partner' => Group::factory()->create()->id]), [
            'externalId' => 'test-external-id',
            'firstName' => 'John',
            'lastName' => 'Doe',
            'email' => 'john.doe@example.com',
        ])->assertForbidden()->assertJson(fn (AssertableJson $json) => $json->where('message', 'Missing request headers.'));
    });

    it('validates required fields', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::PartnersCreate->value,
        ]);

        $destinationGroup = $client->groups()->save(
            Group::factory()->canOwnApplications()->make()
        );

        $partner = Group::factory()->for($destinationGroup, 'destinationGroup')->create([
            'platform' => Platform::IntroducerPortal,
        ]);

        postJson(route('external-api:partners.users.store', ['partner' => $partner->id]), [], [
            RequestHeader::NodifiGroupId->value => $destinationGroup->id,
        ])->assertStatus(422)->assertJsonValidationErrors(['externalId', 'firstName', 'lastName', 'email']);
    });

    it('creates partner user', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::PartnersCreate->value,
        ]);

        $destinationGroup = $client->groups()->save(
            Group::factory()->canOwnApplications()->mycrm()->make()
        );

        PlatformDomain::factory()->introducer()->for($destinationGroup)->create([
            'domain' => 'test-introducer.test',
        ]);

        $partner = Group::factory()->for($destinationGroup, 'destinationGroup')->create([
            'platform' => Platform::IntroducerPortal,
            'crm' => $destinationGroup->crm,
        ]);

        $response = postJson(route('external-api:partners.users.store', ['partner' => $partner->id]), [
            'externalId' => 'test-external-id',
            'firstName' => 'John',
            'lastName' => 'Doe',
            'email' => 'john.doe@example.com',
            'mobile' => '0498765432',
        ], [
            RequestHeader::NodifiGroupId->value => $destinationGroup->id,
        ])
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', fn (AssertableJson $json) => $json
                    ->has('partner', fn (AssertableJson $json) => $json
                        ->where('id', $partner->id)
                        ->where('name', $partner->name)
                    )
                    ->where('externalId', 'test-external-id')
                    ->where('firstName', 'John')
                    ->where('lastName', 'Doe')
                    ->where('email', 'john.doe@example.com')
                    ->where('mobile', '0498765432')
                    ->has('id')
                )
            );

        expect(User::find($response->json('data.id')))
            ->groups->toHaveCount(1)
            ->groups->get(0)->id->toBe($partner->id);

        assertDatabaseHas('users', [
            'default_group_id' => $partner->id,
            'email' => 'john.doe@example.com',
            'platform' => Platform::IntroducerPortal,
            'active' => 1,
            'mycrm_id' => 'test-external-id',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'name' => 'John Doe',
            'phone' => '0498765432',
        ]);
    });

    it('only allows client-linked destination groups', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: [
            ExternalApiScopes::PartnersCreate->value,
        ]);

        $destinationGroup = Group::factory()->canOwnApplications()->create();
        $partner = Group::factory()->create();

        postJson(route('external-api:partners.users.store', ['partner' => $partner->id]), [
            'externalId' => 'test-external-id',
            'firstName' => 'John',
            'lastName' => 'Doe',
            'email' => 'john.doe@example.com',
        ], [
            RequestHeader::NodifiGroupId->value => $destinationGroup->id,
        ])->assertForbidden()->assertJson(fn (AssertableJson $json) => $json->where('message', 'Group or user inaccessible.'));
    });

    it('disallows duplicate partner user for a partner', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::PartnersCreate->value,
        ]);

        $destinationGroup = $client->groups()->save(
            Group::factory()->canOwnApplications()->nodifiCrm()->make()
        );

        $partner = Group::factory()->for($destinationGroup, 'destinationGroup')->create([
            'platform' => Platform::IntroducerPortal,
            'crm' => $destinationGroup->crm,
        ]);

        $partner->users()->save(
            User::factory()->introducer()->active()->make()->forceFill([
                'default_group_id' => $partner->id,
                'nodificrm_id' => 'test-external-id',
            ])
        );

        postJson(route('external-api:partners.users.store', ['partner' => $partner->id]), [
            'externalId' => 'test-external-id',
            'firstName' => 'Jane',
            'lastName' => 'Smith',
            'email' => 'jane.smith@example.com',
        ], [
            RequestHeader::NodifiGroupId->value => $destinationGroup->id,
        ])->assertStatus(422)->assertJsonValidationErrors([
            'externalId' => 'This user already exists for this partner.',
        ]);
    });

    it('allows duplicate partner user for a different partner', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::PartnersCreate->value,
        ]);

        $destinationGroup = $client->groups()->save(
            Group::factory()->canOwnApplications()->nodifiCrm()->make()
        );

        $partner = Group::factory()->for($destinationGroup, 'destinationGroup')->create([
            'platform' => Platform::IntroducerPortal,
            'crm' => $destinationGroup->crm,
        ]);

        $otherPartner = Group::factory()->canOwnApplications()->mycrm()->create();

        $otherPartner->users()->save(
            User::factory()->active()->introducer()->make()->forceFill([
                'default_group_id' => $otherPartner->id,
                'mycrm_id' => 'test-external-id',
                'email' => 'other@example.com',
            ])
        );

        postJson(route('external-api:partners.users.store', ['partner' => $partner->id]), [
            'externalId' => 'test-external-id',
            'firstName' => 'Jane',
            'lastName' => 'Smith',
            'email' => 'jane.smith@example.com',
        ], [
            RequestHeader::NodifiGroupId->value => $destinationGroup->id,
        ])->assertCreated();
    });
});
