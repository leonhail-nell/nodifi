<?php

declare(strict_types=1);

use App\Crm\Enums\TaggedRole;
use App\Crm\Organisations\Http\Controllers\BulkEditOrganisationsController;
use App\Models\Crm\Organisation;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(BulkEditOrganisationsController::class, function () {
    it('returns zero affected as roles are computed from relationships', function () {
        $user = User::factory()
            ->active()
            ->newcrm()
            ->create();

        $org = Organisation::factory()
            ->ownedByBrokerGroup($user->defaultGroup)
            ->create();

        actingAs($user);

        postJson(route('api.v2.organisations.bulk.edit'), [
            'organisations' => [$org->id],
            'addRoles' => [TaggedRole::Client->value],
        ])
            ->assertCreated()
            ->assertJsonFragment(['affected' => 0]);
    });

    it('validates organisations are required', function () {
        $user = User::factory()
            ->active()
            ->newcrm()
            ->create();

        actingAs($user);

        postJson(route('api.v2.organisations.bulk.edit'), [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['organisations']);
    });

    it('validates organisations must exist', function () {
        $user = User::factory()
            ->active()
            ->newcrm()
            ->create();

        actingAs($user);

        postJson(route('api.v2.organisations.bulk.edit'), [
            'organisations' => ['non-existent-id'],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['organisations.0']);
    });

    it('validates role enum values', function () {
        $user = User::factory()
            ->active()
            ->newcrm()
            ->create();

        $org = Organisation::factory()
            ->ownedByBrokerGroup($user->defaultGroup)
            ->create();

        actingAs($user);

        postJson(route('api.v2.organisations.bulk.edit'), [
            'organisations' => [$org->id],
            'addRoles' => ['invalid-role'],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['addRoles.0']);
    });
});
