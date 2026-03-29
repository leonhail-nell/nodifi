<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\User;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = User::factory()
        ->groupAppManager()
        ->newcrm()
        ->create();

    $this->broker->defaultGroup()->associate($this->brokerGroup)->save();
    $this->broker->groups()->attach($this->brokerGroup);

    actingAs($this->broker);
});

it('returns an empty array when the group has no not-settled applications this month', function () {
    getJson(route('api.v2.crm-dashboard.business.pipeline.not-settled'))
        ->assertOk()
        ->assertExactJson([]);
});

it('returns the expected aggregate data structure and values', function () {
    Date::setTestNow('2025-06-15');

    $application = Application::factory()
        ->committed()
        ->withLoan(['estimated_settlement' => '2025-06-20'])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
        ]);

    $application->loan->forceFill([
        'actual_broker_fee' => 1_100.00,
        'actual_lender_rebate' => 550.00,
        'actual_broker_commission_inc_gst' => 1_100.00,
    ])->save();

    getJson(route('api.v2.crm-dashboard.business.pipeline.not-settled'))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->count(1)
            ->first(fn (AssertableJson $json) => $json
                ->where('brokerId', (string) $this->broker->id)
                ->where('brokerName', $this->broker->name)
                ->where('records', 1)
                ->has('originationFee', fn (AssertableJson $json) => $json
                    ->where('value', '1000.00')
                    ->where('currency', '$1,000.00')
                )
                ->has('lenderRebate', fn (AssertableJson $json) => $json
                    ->where('value', '500.00')
                    ->where('currency', '$500.00')
                )
                ->has('brokerage', fn (AssertableJson $json) => $json
                    ->where('value', '1000.00')
                    ->where('currency', '$1,000.00')
                )
                ->has('totalCommission', fn (AssertableJson $json) => $json
                    ->where('value', '2500.00')
                    ->where('currency', '$2,500.00')
                )
            )
        );
});

it('returns not-settled applications for all brokers in the group when no userIds are provided', function () {
    $otherBroker = User::factory()->newcrm()->create();
    $otherBroker->defaultGroup()->associate($this->brokerGroup)->save();
    $otherBroker->groups()->attach($this->brokerGroup);

    Application::factory()
        ->committed()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
        ]);

    Application::factory()
        ->committed()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $otherBroker->id,
        ]);

    getJson(route('api.v2.crm-dashboard.business.pipeline.not-settled'))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->count(2)
        );
});

it('returns not-settled applications for specified brokers when userIds are provided', function () {
    $otherBroker = User::factory()->newcrm()->create();
    $otherBroker->defaultGroup()->associate($this->brokerGroup)->save();
    $otherBroker->groups()->attach($this->brokerGroup);

    Application::factory()
        ->committed()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
        ]);

    Application::factory()
        ->committed()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $otherBroker->id,
        ]);

    getJson(route('api.v2.crm-dashboard.business.pipeline.not-settled', [
        'userIds' => [$otherBroker->id],
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->count(1)
            ->first(fn (AssertableJson $json) => $json
                ->where('brokerId', (string) $otherBroker->id)
                ->etc()
            )
        );
});

it('returns last month not-settled applications when lastMonth is true', function () {
    Application::factory()
        ->committed()
        ->withLoan(['estimated_settlement' => Date::now()->subMonthNoOverflow()->startOfMonth()])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
        ]);

    getJson(route('api.v2.crm-dashboard.business.pipeline.not-settled', ['lastMonth' => true]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->count(1)
            ->first(fn (AssertableJson $json) => $json
                ->where('brokerId', (string) $this->broker->id)
                ->where('records', 1)
                ->etc()
            )
        );
});
