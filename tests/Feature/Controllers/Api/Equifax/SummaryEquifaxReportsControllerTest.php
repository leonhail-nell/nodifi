<?php

declare(strict_types=1);

use App\Equifax\Enums\Status;
use App\Equifax\ReportSummary\Data\ReportSummaryData;
use App\Models\Application\EquifaxReport;
use App\Nodifi\Money\Money;
use App\User;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Equifax');

beforeEach(function () {
    Passport::actingAs($this->user = $this->resolveActor('group_app_manager'));

    Date::setTestNow('2025-02-10');

    $this->user->defaultGroup->settings->canUseEquifax = true;
    $this->user->defaultGroup->save();

    $this->otherGroupUser = User::factory()->create([
        'default_group_id' => $this->user->defaultGroup->id,
    ]);

    $otherUser = User::factory()->withDefaultGroup([
        'settings' => [
            'canUseEquifax' => true,
        ],
    ])->create();

    $this->equifaxReport = EquifaxReport::factory()->createMany([
        [
            'equifax_id' => '1',
            'user_id' => $this->user->id,
            'group_id' => $this->user->defaultGroup->id,
            'status' => Status::Failed,
            'created_at' => Date::now(),
            'price' => Money::make(20),
        ],
        [
            'equifax_id' => '2',
            'user_id' => $otherUser->id,
            'group_id' => $otherUser->default_group_id,
            'status' => Status::Complete,
            'created_at' => Date::now()->subDays(4),
            'price' => Money::make(20),
        ],
        [
            'equifax_id' => '3',
            'user_id' => $this->otherGroupUser->id,
            'group_id' => $this->otherGroupUser->default_group_id,
            'status' => Status::Complete,
            'created_at' => Date::now()->subDays(2),
            'price' => Money::make(20),
        ],
        [
            'equifax_id' => '4',
            'user_id' => $this->user->id,
            'group_id' => $this->user->defaultGroup->id,
            'status' => Status::Complete,
            'created_at' => Date::now(),
            'price' => Money::make(20),
        ],
        [
            'equifax_id' => '5',
            'user_id' => $this->user->id,
            'group_id' => $this->user->defaultGroup->id,
            'status' => Status::Complete,
            'created_at' => Date::now()->subDays(20),
            'price' => Money::make(20),
        ],
    ]);
});

it('disallows users from listing equifax reports when the feature is disabled', function () {
    $this->user->defaultGroup->settings->canUseEquifax = false;
    $this->user->save();

    getJson(route('api.v2.equifax-reports.summary'))->assertForbidden();
});

it('throws error when user has no group app manager role ', function () {
    Passport::actingAs($user = $this->resolveActor('user'));
    $user->defaultGroup->settings->canUseEquifax = true;
    $user->defaultGroup->save();

    getJson(route('api.v2.equifax-reports.summary'))->assertForbidden();
});

it('disallows users with no default group', function () {
    $this->user->defaultGroup()->dissociate()->save();

    getJson(route('api.v2.equifax-reports.summary'))->assertForbidden();
});

it('returns summary data of the current month', function () {
    getJson(route('api.v2.equifax-reports.summary'))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)
                ->toHaveDataStructure(ReportSummaryData::class)
                ->and($response->json())
                ->completed->toBe(2)
                ->failed->toBe(1)
                ->cost->value->toBe('40.00');
        });
});

it('shows the summary report with the given inputs', function () {
    getJson(route('api.v2.equifax-reports.summary', [
        'user' => $this->otherGroupUser->id,
        'dateFrom' => '2025-02-07',
        'dateTo' => '2025-02-08',
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)
                ->toHaveDataStructure(ReportSummaryData::class)
                ->and($response->json())
                ->completed->toBe(1)
                ->failed->toBe(0)
                ->cost->value->toBe('20.00');
        });
});
