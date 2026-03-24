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

it('returns settled applications owned by the authenticated user', function () {
    $application = Application::factory()
        ->won()
        ->withLoan()
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
        ]);

    getJson(route('api.v2.crm-dashboard.broker.pipeline.settlements'))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.id', $application->id);
});

it('returns the expected row data structure and values for each settlement', function () {
    Date::setTestNow('2025-01-16');

    $application = Application::factory()
        ->won()
        ->withLoan()
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
            'settlement_date' => '2025-01-10',
            'enquiry_reference' => 'YY-1234',
        ]);

    $application->loan->forceFill([
        'actual_broker_commission_inc_gst' => 2_500.00,
    ])->save();

    getJson(route('api.v2.crm-dashboard.broker.pipeline.settlements'))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJson(fn (AssertableJson $json) => $json
            ->first(fn (AssertableJson $json) => $json
                ->where('id', $application->id)
                ->where('enquiryReference', 'YY-1234')
                ->has('dealName')
                ->has('totalCommission', fn (AssertableJson $json) => $json
                    ->where('value', '2272.73')
                    ->where('currency', '$2,272.73')
                )
                ->where('settlementDate', '2025-01-10')
            )
        );
});

it('returns at most 5 results sorted by settlement date descending', function () {
    Date::setTestNow('2025-01-16');

    Application::factory()
        ->won()
        ->withLoan()
        ->count(6)
        ->sequence(
            ['settlement_date' => '2025-01-01'],
            ['settlement_date' => '2025-01-02'],
            ['settlement_date' => '2025-01-03'],
            ['settlement_date' => '2025-01-04'],
            ['settlement_date' => '2025-01-05'],
            ['settlement_date' => '2025-01-06'],
        )
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
        ]);

    getJson(route('api.v2.crm-dashboard.broker.pipeline.settlements'))
        ->assertOk()
        ->assertJsonCount(5)
        ->assertJson(fn (AssertableJson $json) => $json
            ->has(0, fn (AssertableJson $json) => $json
                ->where('settlementDate', '2025-01-06')
                ->etc()
            )
            ->has(1, fn (AssertableJson $json) => $json
                ->where('settlementDate', '2025-01-05')
                ->etc()
            )
        );
});
