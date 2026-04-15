<?php

declare(strict_types=1);

use App\Crm\Organisations\Http\Controllers\BulkArchiveOrganisationsController;
use App\Models\Crm\Organisation;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(BulkArchiveOrganisationsController::class, function () {
    it('archives multiple organisations', function () {
        $user = User::factory()
            ->active()
            ->newcrm()
            ->create();

        $org1 = Organisation::factory()
            ->ownedByBrokerGroup($user->defaultGroup)
            ->create();

        $org2 = Organisation::factory()
            ->ownedByBrokerGroup($user->defaultGroup)
            ->create();

        actingAs($user);

        postJson(route('api.v2.organisations.bulk.archive'), [
            'organisations' => [$org1->id, $org2->id],
        ])
            ->assertCreated()
            ->assertJsonFragment(['affected' => 2]);

        expect($org1->refresh())->isArchived()->toBeTrue();
        expect($org2->refresh())->isArchived()->toBeTrue();
    });

    it('does not archive already archived organisations', function () {
        $user = User::factory()
            ->active()
            ->newcrm()
            ->create();

        $activeOrg = Organisation::factory()
            ->ownedByBrokerGroup($user->defaultGroup)
            ->create();

        $archivedOrg = Organisation::factory()
            ->ownedByBrokerGroup($user->defaultGroup)
            ->archived()
            ->create();

        actingAs($user);

        postJson(route('api.v2.organisations.bulk.archive'), [
            'organisations' => [$activeOrg->id, $archivedOrg->id],
        ])
            ->assertCreated()
            ->assertJsonFragment(['affected' => 1]);

        expect($activeOrg->refresh())->isArchived()->toBeTrue();
    });

    it('validates organisations are required', function () {
        $user = User::factory()
            ->active()
            ->newcrm()
            ->create();

        actingAs($user);

        postJson(route('api.v2.organisations.bulk.archive'), [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['organisations']);
    });

    it('validates organisations must exist', function () {
        $user = User::factory()
            ->active()
            ->newcrm()
            ->create();

        actingAs($user);

        postJson(route('api.v2.organisations.bulk.archive'), [
            'organisations' => ['non-existent-id'],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['organisations.0']);
    });
});
