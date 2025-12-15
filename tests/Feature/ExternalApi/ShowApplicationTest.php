<?php

declare(strict_types=1);

use App\Enums\RequestHeader;
use App\ExternalApi\Enums\ApplicationScopes;
use App\ExternalApi\Http\Controllers\ShowApplicationController;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Loan;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ExternalApi', 'ExternalApi-Applications');

describe(ShowApplicationController::class, function () {
    it('requires authentication', function () {
        getJson(route('external-api:applications.show', [
            'application' => Application::factory()->create(),
        ]))->assertUnauthorized();
    });

    it('requires authorisation scope', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: []);

        getJson(route('external-api:applications.show', [
            'application' => Application::factory()->create(),
        ]))->assertForbidden();
    });

    it('requires read scope', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: [
            'testing',
        ]);

        getJson(route('external-api:applications.show', [
            'application' => Application::factory()->create(),
        ]))->assertForbidden();
    });

    it('shows applications for authorised client', function () {
        $client = test()->createClient();

        Passport::actingAsClient(client: $client, scopes: [
            ApplicationScopes::Read->value,
        ]);

        /** @var \App\Models\Application\Group */
        $group = Group::factory()
            ->hasAttached($client)
            ->canOwnApplications()
            ->create();

        /** @var \App\User */
        $owner = User::factory()
            ->active()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->create();

        /** @var \App\Models\Application\Application */
        $application = $group->applications()->save(
            Application::factory()->owned($owner)->has(Loan::factory())->create()
        );

        getJson(route('external-api:applications.show', [
            'application' => $application,
        ]), [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $application->owner_user_id,
        ])
            ->assertOk()
            ->tap(fn ($r) => dump($r->json()))
            ->assertJson(fn (AssertableJson $json) => $json->where('data.id', $application->id)->etc());
    });

    it('shows only client-linked applications', function () {
        $client = test()->createClient();

        Passport::actingAsClient($client, [
            ApplicationScopes::Read->value,
        ]);

        $group = Group::factory()
            ->hasAttached($client)
            ->create();

        $user = User::factory()->active()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->create();

        getJson(route('external-api:applications.show', [
            'application' => Application::factory()->grouped()->create(),
        ]), [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])->assertForbidden()->assertJson(fn (AssertableJson $json) => $json->where('message', 'This action is unauthorised.'));
    });
});
