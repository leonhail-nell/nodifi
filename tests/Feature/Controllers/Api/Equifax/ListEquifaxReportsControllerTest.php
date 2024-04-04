<?php

declare(strict_types=1);

use App\Equifax\Enums\ReportType;
use App\Models\Application\EquifaxReport;
use App\User;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Equifax');

beforeEach(function () {
    Date::setTestNow('2024-04-01');
});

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

it("shows all equifax reports for the request user's default group", function () {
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
            'created_at' => Date::now()->subDays(5),
        ],
        [
            'equifax_id' => '2',
            'user_id' => $otherUser->id,
            'group_id' => $otherUser->default_group_id,
            'description' => 'Other group user report',
            'created_at' => Date::now()->subDays(4),
        ],
        [
            'equifax_id' => '3',
            'user_id' => $otherGroupUser->id,
            'group_id' => $otherGroupUser->default_group_id,
            'description' => 'Other group user report',
            'created_at' => Date::now()->subDays(3),
        ],
    ]);

    getJson(route('api.v2.equifax-reports.index'))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json('data'))
                ->toHaveCount(2)
                ->{0}->equifaxId->toBe('3')
                ->{0}->description->toBe('Other group user report')
                ->{1}->equifaxId->toBe('1')
                ->{1}->description->toBe('Request user report');
        });
});

it('paginates the report collection', function () {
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

it('shows equifax reports based on report type', function () {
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
            'description' => 'Score Seeker 1',
            'report_type' => ReportType::ScoreSeeker,
        ],
        [
            'equifax_id' => '2',
            'user_id' => $otherUser->id,
            'group_id' => $otherUser->default_group_id,
            'description' => 'Other group user report',
            'report_type' => ReportType::CommercialApply,
        ],
        [
            'equifax_id' => '3',
            'user_id' => $otherGroupUser->id,
            'group_id' => $otherGroupUser->default_group_id,
            'description' => 'Score Seeker 2',
            'report_type' => ReportType::ScoreSeeker,
        ],
    ]);

    getJson(route('api.v2.equifax-reports.index', [
        'reportType' => 'Score Seeker',
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json('data'))
                ->toHaveCount(2)
                ->{0}->equifaxId->toBe('1')
                ->{0}->description->toBe('Score Seeker 1')
                ->{1}->equifaxId->toBe('3')
                ->{1}->description->toBe('Score Seeker 2');
        });
});

it('shows equifax reports based on equifax user', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup->settings->canUseEquifax = true;
    $user->defaultGroup->save();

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
        ],
        [
            'equifax_id' => '2',
            'user_id' => $otherUser->id,
            'group_id' => $otherUser->default_group_id,
        ],
    ]);

    getJson(route('api.v2.equifax-reports.index', [
        'user' => $user->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json('data'))
                ->toHaveCount(1)
                ->{0}->equifaxId->toBe('1');
        });
});

it('shows equifax reports based on date range', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup->settings->canUseEquifax = true;
    $user->defaultGroup->save();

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
            'created_at' => Date::now()->subDays(2),
        ],
        [
            'equifax_id' => '2',
            'user_id' => $otherUser->id,
            'group_id' => $otherUser->default_group_id,
            'created_at' => Date::now()->subDays(10),
        ],
    ]);

    getJson(route('api.v2.equifax-reports.index', [
        'dateFrom' => Date::now()->subDays(2)->format('Y-m-d'),
        'dateTo' => Date::now()->format('Y-m-d'),
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json('data'))
                ->toHaveCount(1)
                ->{0}->equifaxId->toBe('1');
        });
});

it('shows correct equifax report list when only date to is filled', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup->settings->canUseEquifax = true;
    $user->defaultGroup->save();

    $otherGroupUser = User::factory()->create([
        'default_group_id' => $user->defaultGroup->id,
    ]);

    EquifaxReport::factory()->createMany([
        [
            'equifax_id' => '1',
            'user_id' => $user->id,
            'group_id' => $user->defaultGroup->id,
            'created_at' => Date::now()->subDays(5),
        ],
        [
            'equifax_id' => '2',
            'user_id' => $otherGroupUser->id,
            'group_id' => $otherGroupUser->default_group_id,
            'created_at' => Date::now(),
        ],
        [
            'equifax_id' => '3',
            'user_id' => $user->id,
            'group_id' => $user->default_group_id,
            'created_at' => Date::now()->subDays(10),
        ],
    ]);

    getJson(route('api.v2.equifax-reports.index', [
        'dateTo' => Date::now()->subDays(2)->format('Y-m-d'),
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json('data'))
                ->toHaveCount(2)
                ->{0}->equifaxId->toBe('1')
                ->{1}->equifaxId->toBe('3');
        });
});

it('shows correct equifax report list when only date from is filled', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup->settings->canUseEquifax = true;
    $user->defaultGroup->save();

    $otherGroupUser = User::factory()->create([
        'default_group_id' => $user->defaultGroup->id,
    ]);

    EquifaxReport::factory()->createMany([
        [
            'equifax_id' => '1',
            'user_id' => $user->id,
            'group_id' => $user->defaultGroup->id,
            'created_at' => Date::now()->subDay(),
        ],
        [
            'equifax_id' => '2',
            'user_id' => $otherGroupUser->id,
            'group_id' => $otherGroupUser->default_group_id,
            'created_at' => Date::now(),
        ],
        [
            'equifax_id' => '3',
            'user_id' => $user->id,
            'group_id' => $user->default_group_id,
            'created_at' => Date::now()->subDays(3),
        ],
    ]);

    getJson(route('api.v2.equifax-reports.index', [
        'dateFrom' => Date::now()->subDays(2)->format('Y-m-d'),
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json('data'))
                ->toHaveCount(2)
                ->{0}->equifaxId->toBe('2')
                ->{1}->equifaxId->toBe('1');
        });
});

it('validates absurd combination of date from and date to', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup->settings->canUseEquifax = true;
    $user->defaultGroup->save();

    getJson(route('api.v2.equifax-reports.index', [
        'dateFrom' => Date::now()->subDays(2)->format('Y-m-d'),
        'dateTo' => Date::now()->subDays(3)->format('Y-m-d'),
    ]))
        ->assertBadRequest()
        ->tap(function (TestResponse $response) {
            expect($response->json('fields'))->toContain('dateFrom', 'dateTo');
        });
});

it('cannot accept future dates', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup->settings->canUseEquifax = true;
    $user->defaultGroup->save();

    getJson(route('api.v2.equifax-reports.index', [
        'dateFrom' => Date::now()->addDays(2)->format('Y-m-d'),
        'dateTo' => Date::now()->addDays(3)->format('Y-m-d'),
    ]))
        ->assertBadRequest()
        ->tap(function (TestResponse $response) {
            expect($response->json('fields'))->toContain('dateFrom', 'dateTo');
        });
});

it('disallows searching for users in another group', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup->settings->canUseEquifax = true;
    $user->defaultGroup->save();

    $otherUser = User::factory()->withDefaultGroup()->create();

    getJson(route('api.v2.equifax-reports.index', [
        'user' => $otherUser->id,
    ]))
        ->assertBadRequest()
        ->tap(function (TestResponse $response) {
            expect($response->json('fields'))->toContain('user');
        });
});

it('disallows searching for invalid report type', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup->settings->canUseEquifax = true;
    $user->defaultGroup->save();

    getJson(route('api.v2.equifax-reports.index', [
        'reportType' => 'something made up',
    ]))
        ->assertBadRequest()
        ->tap(function (TestResponse $response) {
            expect($response->json('fields'))->toContain('reportType');
        });
});
