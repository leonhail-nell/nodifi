<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers;

use App\Models\Application\EquifaxReport;
use App\User;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Equifax');

it('disallows users from listing equifax reports when the feature is disabled', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup->settings->canUseEquifax = false;
    $user->save();

    getJson(route('api.v2.equifax-reports.index'))->assertForbidden();
});

it('disallows users from listing equifax reports when they have no default group', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup()->dissociate()->save();

    getJson(route('api.v2.equifax-reports.index'))->assertForbidden();
});

it("it shows all equifax reports for the request user's default group", function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup->settings->canUseEquifax = true;
    $user->defaultGroup->save();

    $otherGroupUser = User::factory()->create([
        'default_group_id' => $user->defaultGroup->id,
    ]);

    $otherUser = User::factory()->withDefaultGroup([
        'settings' => [
            'canUseEquifax' => true,
        ],
    ])->create();

    EquifaxReport::factory()->createMany([
        [
            'equifax_id' => '1',
            'user_id' => $user->id,
            'group_id' => $user->defaultGroup->id,
            'description' => 'Request user report',
        ],
        [
            'equifax_id' => '2',
            'user_id' => $otherUser->id,
            'group_id' => $otherUser->default_group_id,
            'description' => 'Other group user report',
        ],
        [
            'equifax_id' => '3',
            'user_id' => $otherGroupUser->id,
            'group_id' => $otherGroupUser->default_group_id,
            'description' => 'Other group user report',
        ],
    ]);

    getJson(route('api.v2.equifax-reports.index'))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json('data'))
                ->toHaveCount(2)
                ->{0}->equifaxId->toBe('1')
                ->{0}->description->toBe('Request user report')
                ->{1}->equifaxId->toBe('3')
                ->{1}->description->toBe('Other group user report');
        });
});

it('it paginates the report collection', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup->settings->canUseEquifax = true;
    $user->defaultGroup->save();

    $otherGroupUser = User::factory()->create([
        'default_group_id' => $user->defaultGroup->id,
    ]);

    $otherUser = User::factory()->withDefaultGroup([
        'settings' => [
            'canUseEquifax' => true,
        ],
    ])->create();

    EquifaxReport::factory()->createMany([
        [
            'equifax_id' => '1',
            'user_id' => $user->id,
            'group_id' => $user->defaultGroup->id,
            'description' => 'Request user report',
        ],
        [
            'equifax_id' => '2',
            'user_id' => $otherUser->id,
            'group_id' => $otherUser->default_group_id,
            'description' => 'Other group user report',
        ],
        [
            'equifax_id' => '3',
            'user_id' => $otherGroupUser->id,
            'group_id' => $otherGroupUser->default_group_id,
            'description' => 'Other group user report',
        ],
    ]);

    getJson(route('api.v2.equifax-reports.index', [
        'per_page' => 1,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json('data'))
                ->toHaveCount(1)
                ->{0}->equifaxId->toBe('1')
                ->{0}->description->toBe('Request user report');
        });

    getJson(route('api.v2.equifax-reports.index', [
        'per_page' => 1,
        'page' => 2,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json('data'))
                ->toHaveCount(1)
                ->{0}->equifaxId->toBe('3')
                ->{0}->description->toBe('Other group user report');
        });
});
