<?php

declare(strict_types=1);

use App\Enums\Crm;
use App\Enums\RequestHeader;
use App\ExternalApi\Enums\ExternalApiScopes;
use App\ExternalApi\Http\Controllers\CreateOrganisationController;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ExternalApi', 'ExternalApi-Crm');

describe(CreateOrganisationController::class, function () {
    it('requires authentication', function () {
        postJson(route('external-api:organisations.store'))
            ->assertUnauthorized();
    });

    it('requires authorisation scope', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: []);

        postJson(route('external-api:organisations.store'))
            ->assertForbidden();
    });

    it('requires organisation create scope', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: [
            'testing',
        ]);

        postJson(route('external-api:organisations.store'))
            ->assertForbidden();
    });

    it('creates organisations for authorised client', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::OrganisationsCreate->value,
        ]);

        /** @var \App\Models\Application\Group */
        $group = Group::factory()->hasAttached($client)->newcrm()->create();

        /** @var \App\User */
        $user = User::factory()
            ->active()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->create();

        postJson(route('external-api:organisations.store'), [
            'entityType' => 'Company',
            'abn' => '12345678901',
            'legalName' => 'Test Business Pty Ltd',
            'businessName' => 'Test Business',
        ], [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', fn (AssertableJson $json) => $json
                    ->where('entityType', 'Company')
                    ->where('abn', '12345678901')
                    ->where('legalName', 'Test Business Pty Ltd')
                    ->where('businessName', 'Test Business')
                    ->has('owner', fn (AssertableJson $json) => $json
                        ->where('id', $user->id)
                        ->where('name', $user->name)
                        ->where('email', $user->email)
                    )
                    ->has('brokerGroup', fn (AssertableJson $json) => $json
                        ->where('id', $group->id)
                        ->where('name', $group->name)
                    )
                    ->etc()
                )
            );

        expect(Organisation::where('legal_name', 'Test Business Pty Ltd')->value('owning_user_id'))
            ->toBe($user->id);
    });

    it('returns conflict when duplicates exist and not acknowledged', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::OrganisationsCreate->value,
        ]);

        /** @var \App\Models\Application\Group */
        $group = Group::factory()->hasAttached($client)->newcrm()->create();

        /** @var \App\User */
        $user = User::factory()
            ->active()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->create();

        Organisation::factory()
            ->ownedByBrokerGroup($group)
            ->company()
            ->create([
                'legal_name' => 'Existing Business Pty Ltd',
            ]);

        postJson(route('external-api:organisations.store'), [
            'entityType' => 'Company',
            'legalName' => 'Existing Business Pty Ltd',
            'duplicatesAcknowledged' => false,
        ], [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
            ->assertStatus(409)
            ->assertJsonValidationErrors([
                'organisation' => 'Duplicates exist for the provided details and have not been acknowledged.',
            ]);
    });

    it('creates organisation when duplicates acknowledged', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::OrganisationsCreate->value,
        ]);

        /** @var \App\Models\Application\Group */
        $group = Group::factory()->hasAttached($client)->newcrm()->create();

        /** @var \App\User */
        $user = User::factory()
            ->active()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->create();

        Organisation::factory()
            ->ownedByBrokerGroup($group)
            ->company()
            ->create([
                'abn' => '11111111111',
                'legal_name' => 'Existing Business Pty Ltd',
            ]);

        postJson(route('external-api:organisations.store'), [
            'entityType' => 'Company',
            'abn' => '22222222222',
            'legalName' => 'Existing Business Pty Ltd',
            'duplicatesAcknowledged' => true,
        ], [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', fn (AssertableJson $json) => $json
                    ->where('abn', '22222222222')
                    ->where('legalName', 'Existing Business Pty Ltd')
                    ->has('brokerGroup', fn (AssertableJson $json) => $json
                        ->where('id', $group->id)
                        ->where('name', $group->name)
                    )
                    ->etc()
                )
            );

        expect(Organisation::where([
            'legal_name' => 'Existing Business Pty Ltd',
        ])->count())->toBe(2);
    });

    it('creates only for client-linked groups', function () {
        $client = test()->createClient();

        Passport::actingAsClient($client, [
            ExternalApiScopes::OrganisationsCreate->value,
        ]);

        $group = Group::factory()
            ->hasAttached($client)
            ->newcrm()
            ->create();

        $unlinkedGroup = Group::factory()->create();

        $user = User::factory()->active()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->create();

        postJson(route('external-api:organisations.store'), [
            'entityType' => 'Company',
            'legalName' => 'Test Business',
        ], [
            RequestHeader::NodifiGroupId->value => $unlinkedGroup->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])->assertForbidden()->assertJson(fn (AssertableJson $json) => $json->where('message', 'Group or user inaccessible.'));
    });

    it('prevents creation for non-NewCRM groups', function (?Crm $crm) {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::OrganisationsCreate->value,
        ]);

        /** @var \App\Models\Application\Group */
        $group = Group::factory()->hasAttached($client)->create(['crm' => $crm]);

        /** @var \App\User */
        $user = User::factory()
            ->active()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->create();

        postJson(route('external-api:organisations.store'), [
            'entityType' => 'Company',
            'legalName' => 'Test Business Pty Ltd',
        ], [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'group' => "Organisation creation is not available on this endpoint for your group's CRM.",
            ]);
    })->with([
        Crm::MyCRM,
        Crm::NodifiCRM,
        Crm::PSP,
        null,
    ]);

    it('rejects invalid entity types', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::OrganisationsCreate->value,
        ]);

        /** @var \App\Models\Application\Group */
        $group = Group::factory()->hasAttached($client)->newcrm()->create();

        /** @var \App\User */
        $user = User::factory()
            ->active()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->create();

        postJson(route('external-api:organisations.store'), [
            'entityType' => 'InvalidType',
            'legalName' => 'Test Business Pty Ltd',
        ], [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['entityType']);
    });

    it('rejects invalid trust types', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::OrganisationsCreate->value,
        ]);

        /** @var \App\Models\Application\Group */
        $group = Group::factory()->hasAttached($client)->newcrm()->create();

        /** @var \App\User */
        $user = User::factory()
            ->active()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->create();

        postJson(route('external-api:organisations.store'), [
            'entityType' => 'Trust',
            'trustType' => 'Invalid Trust Type',
            'legalName' => 'Test Trust',
        ], [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['trustType']);
    });
});
