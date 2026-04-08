<?php

declare(strict_types=1);

use App\Http\Controllers\Api\GetSystemNotificationsController;
use App\Models\SystemNotification;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Api');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');
});

describe(GetSystemNotificationsController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.system-notifications.index'))
            ->assertUnauthorized();
    });

    it('returns active system notifications', function () {
        SystemNotification::factory()->active()->create([
            'title' => 'Active Notice',
            'description' => 'This is an active notification.',
            'severity' => 'warning',
        ]);

        SystemNotification::factory()->expired()->create([
            'title' => 'Expired Notice',
        ]);

        SystemNotification::factory()->scheduled()->create([
            'title' => 'Scheduled Notice',
        ]);

        Passport::actingAs($this->actor);

        getJson(route('api.v2.system-notifications.index'))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment([
                'title' => 'Active Notice',
                'description' => 'This is an active notification.',
                'severity' => 'warning',
            ]);
    });

    it('returns an empty array when no active notifications exist', function () {
        Passport::actingAs($this->actor);

        getJson(route('api.v2.system-notifications.index'))
            ->assertOk()
            ->assertJsonCount(0);
    });
});
