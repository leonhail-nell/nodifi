<?php

declare(strict_types=1);

use App\Enums\FinancialMethod;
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

it('returns not-settled applications owned by the authenticated user', function () {
    $application = Application::factory()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
        ]);

    getJson(route('api.v2.crm-dashboard.business.pipeline.not-settled.expanded'))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('totalRecords', 1)
            ->has('brokers', 1, fn (AssertableJson $json) => $json
                ->where('brokerId', $this->broker->id)
                ->where('brokerName', $this->broker->name)
                ->has('deals', 1, fn (AssertableJson $json) => $json
                    ->where('id', $application->id)
                    ->where('brokerId', $this->broker->id)
                    ->where('brokerName', $this->broker->name)
                    ->etc()
                )
                ->etc()
            )
            ->etc()
        );
});

it('returns the expected row data structure and values for each not-settled deal', function () {
    Date::setTestNow('2025-01-16');

    $application = Application::factory()
        ->withLoan(['estimated_settlement' => '2025-01-15'])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
            'enquiry_reference' => 'YY-9236',
        ]);

    $application->loan->forceFill([
        'actual_broker_fee' => 1_100.00,
        'actual_lender_rebate' => 550.00,
        'actual_broker_commission_inc_gst' => 1_210.00,
        'actual_lender_reference' => 'REF123',
        'brokerage_method' => FinancialMethod::Dollar->value,
    ])->save();

    getJson(route('api.v2.crm-dashboard.business.pipeline.not-settled.expanded'))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('totalRecords', 1)
            ->has('totalOriginationFee', fn (AssertableJson $json) => $json
                ->where('value', '1000.00')
                ->where('currency', '$1,000.00')
            )
            ->has('totalLenderRebate', fn (AssertableJson $json) => $json
                ->where('value', '500.00')
                ->where('currency', '$500.00')
            )
            ->has('totalBrokerage', fn (AssertableJson $json) => $json
                ->where('value', '1000.00')
                ->where('currency', '$1,000.00')
            )
            ->has('totalCommission', fn (AssertableJson $json) => $json
                ->where('value', '2600.00')
                ->where('currency', '$2,600.00')
            )
            ->has('totalNaf', fn (AssertableJson $json) => $json
                ->where('value', '1100.00')
                ->where('currency', '$1,100.00')
            )
            ->has('brokers', 1, fn (AssertableJson $json) => $json
                ->where('brokerId', $this->broker->id)
                ->where('brokerName', $this->broker->name)
                ->where('totalRecords', 1)
                ->has('totalOriginationFee', fn (AssertableJson $json) => $json
                    ->where('value', '1000.00')
                    ->where('currency', '$1,000.00')
                )
                ->has('totalLenderRebate', fn (AssertableJson $json) => $json
                    ->where('value', '500.00')
                    ->where('currency', '$500.00')
                )
                ->has('totalBrokerage', fn (AssertableJson $json) => $json
                    ->where('value', '1000.00')
                    ->where('currency', '$1,000.00')
                )
                ->has('totalCommission', fn (AssertableJson $json) => $json
                    ->where('value', '2600.00')
                    ->where('currency', '$2,600.00')
                )
                ->has('totalNaf', fn (AssertableJson $json) => $json
                    ->where('value', '1100.00')
                    ->where('currency', '$1,100.00')
                )
                ->has('deals', 1, fn (AssertableJson $json) => $json
                    ->where('id', $application->id)
                    ->where('brokerId', $this->broker->id)
                    ->where('brokerName', $this->broker->name)
                    ->where('enquiryNumber', 'YY-9236')
                    ->where('applicantName', null)
                    ->where('settlementDate', '2025-01-15')
                    ->has('dealName')
                    ->where('lender', null)
                    ->where('lenderReference', 'REF123')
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
                        ->where('value', '2600.00')
                        ->where('currency', '$2,600.00')
                    )
                    ->has('naf', fn (AssertableJson $json) => $json
                        ->where('value', '1100.00')
                        ->where('currency', '$1,100.00')
                    )
                    ->where('introducer', null)
                    ->where('introducerContact', null)
                )
            )
        );
});

it('excludes applications owned by other users', function () {
    $otherUser = User::factory()->newcrm()->create();

    Application::factory()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $otherUser->default_group_id,
            'owner_user_id' => $otherUser->id,
        ]);

    getJson(route('api.v2.crm-dashboard.business.pipeline.not-settled.expanded'))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('totalRecords', 0)
            ->has('brokers', 0)
            ->etc()
        );
});

it('returns deals for the specified broker when specific brokers are provided', function () {
    $otherUser = User::factory()
        ->newcrm()
        ->create();

    $otherUser->defaultGroup()->associate($this->brokerGroup)->save();
    $otherUser->groups()->attach($this->brokerGroup);

    $application = Application::factory()
        ->withLoan(['estimated_settlement' => Date::now()])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $otherUser->id,
        ]);

    getJson(route('api.v2.crm-dashboard.business.pipeline.not-settled.expanded', [
        'userIds' => [$otherUser->id],
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('totalRecords', 1)
            ->has('brokers', 1, fn (AssertableJson $json) => $json
                ->where('brokerId', $otherUser->id)
                ->has('deals', 1, fn (AssertableJson $json) => $json
                    ->where('id', $application->id)
                    ->where('brokerId', $otherUser->id)
                    ->etc()
                )
                ->etc()
            )
            ->etc()
        );
});

it('rejects specific brokers that are not accessible to the authenticated user', function () {
    $inaccessibleBroker = User::factory()
        ->newcrm()
        ->create();

    getJson(route('api.v2.crm-dashboard.business.pipeline.not-settled.expanded', [
        'userIds' => [$inaccessibleBroker->id],
    ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['userIds.0']);
});
